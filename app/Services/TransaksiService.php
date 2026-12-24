<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    /**
     * Memproses transaksi secara atomik (F-05 & F-12):
     * - Mendukung kanal 'toko', 'wa', dan 'web' (self-order pelanggan tanpa user login)
     * - Menggabungkan baris produk duplikat
     * - Mengunci baris produk (lockForUpdate) & mencegah stok minus (qty <= stok_saat_ini)
     * - Menghitung subtotal, total belanja (+ ongkir), dan kembalian tunai
     * - Menghasilkan pickup_code otomatis untuk pengambilan di toko (Ambil di Toko)
     */
    public function proses(array $data, ?User $user = null): Transaction
    {
        $kanal = $data['kanal'];
        $isRemote = in_array($kanal, ['wa', 'web'], true);
        $isGosend = $isRemote && ($data['metode_pengiriman'] ?? null) === 'gosend';
        $isAmbil = $isRemote && ($data['metode_pengiriman'] ?? null) === 'ambil';
        $ongkir = $isGosend ? (int) ($data['ongkir'] ?? 0) : 0;

        $items = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('qty'));

        return DB::transaction(function () use ($data, $items, $kanal, $isRemote, $isGosend, $isAmbil, $ongkir, $user): Transaction {
            $products = Product::whereIn('id', $items->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotalAll = 0;
            $lines = [];

            foreach ($items as $productId => $qty) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak ditemukan di sistem.',
                    ]);
                }

                // Cegah stok minus: qty <= stok_saat_ini (F-06)
                if ($qty > $product->stok_saat_ini) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama_produk} tidak cukup (tersisa {$product->stok_saat_ini}, diminta {$qty}).",
                    ]);
                }

                $harga = (int) ($data['tipe_harga'] === 'reseller'
                    ? $product->harga_reseller
                    : $product->harga_normal);
                $subtotal = $harga * $qty;
                $subtotalAll += $subtotal;

                $lines[] = [
                    'product_id' => $productId,
                    'qty' => $qty,
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ];
            }

            $pajak = (int) round($subtotalAll * Transaction::TAX_RATE);
            $total = $subtotalAll + $pajak + $ongkir;

            // Pada self-order 'web', pelanggan belum menyerahkan uang tunai saat checkout (Bayar di Toko dibayar saat ambil)
            if ($kanal === 'web') {
                $dibayar = $data['metode_bayar'] === 'tunai' ? 0 : $total;
                $kembalian = 0;
            } else {
                $dibayar = $data['metode_bayar'] === 'tunai'
                    ? (int) $data['uang_dibayar']
                    : $total;

                if ($dibayar < $total) {
                    throw ValidationException::withMessages([
                        'uang_dibayar' => 'Uang yang dibayar kurang dari total belanja (Rp '.number_format($total, 0, ',', '.').').',
                    ]);
                }

                $kembalian = $dibayar - $total;
            }

            $alamatKirim = null;
            if ($isGosend) {
                $alamatKirim = trim((string) ($data['alamat_pengiriman'] ?? ''));
                $patokan = trim((string) ($data['patokan'] ?? ''));
                if ($patokan !== '') {
                    $alamatKirim .= ' (Patokan: '.$patokan.')';
                }
            }

            $customerId = $data['customer_id'] ?? null;
            if (! $customerId && $kanal === 'web' && ! empty($data['nomor_wa'])) {
                $customerId = Customer::where('nomor_whatsapp', $data['nomor_wa'])->value('id');
            }

            $transaction = Transaction::create([
                'nomor_transaksi' => Transaction::generateNomor(),
                'tanggal' => now()->toDateString(),
                'user_id' => $user?->id,
                'customer_id' => $customerId,
                'kanal' => $kanal,
                'metode_pengiriman' => $isRemote ? $data['metode_pengiriman'] : null,
                'nama_pemesan' => $isRemote ? $data['nama_pemesan'] : null,
                'nomor_wa' => $isRemote ? $data['nomor_wa'] : null,
                'alamat_pengiriman' => $alamatKirim,
                'jarak_km' => $isGosend ? ($data['jarak_km'] ?? null) : null,
                'latitude' => $isGosend ? ($data['latitude'] ?? null) : null,
                'longitude' => $isGosend ? ($data['longitude'] ?? null) : null,
                'tipe_harga' => $data['tipe_harga'],
                'metode_bayar' => $data['metode_bayar'],
                'ongkir' => $ongkir,
                'pajak' => $pajak,
                'pickup_code' => $isAmbil ? Transaction::generatePickupCode() : null,
                'courier_info' => $data['courier_info'] ?? null,
                'total_harga' => $total,
                'uang_dibayar' => $dibayar,
                'kembalian' => $kembalian,
                'status' => $isRemote ? 'menunggu' : 'selesai',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $transaction->details()->createMany($lines);

            foreach ($lines as $line) {
                $products[$line['product_id']]->decrement('stok_saat_ini', $line['qty']);
            }

            return $transaction;
        });
    }
}
