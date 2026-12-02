<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    /**
     * Memproses transaksi secara atomik (F-05):
     * - Menggabungkan baris produk duplikat
     * - Mengunci baris produk (lockForUpdate) & mencegah stok minus (qty <= stok_saat_ini)
     * - Menghitung subtotal, total belanja (+ ongkir), dan kembalian tunai
     * - Menyimpan header transaksi, detail item, dan mengurangi stok otomatis
     */
    public function proses(array $data, User $user): Transaction
    {
        $isWa = $data['kanal'] === 'wa';
        $isGosend = $isWa && ($data['metode_pengiriman'] ?? null) === 'gosend';
        $ongkir = $isGosend ? (int) ($data['ongkir'] ?? 0) : 0;

        $items = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('qty'));

        return DB::transaction(function () use ($data, $items, $isWa, $isGosend, $ongkir, $user): Transaction {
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

            $total = $subtotalAll + $ongkir;
            $dibayar = $data['metode_bayar'] === 'tunai'
                ? (int) $data['uang_dibayar']
                : $total;

            if ($dibayar < $total) {
                throw ValidationException::withMessages([
                    'uang_dibayar' => 'Uang yang dibayar kurang dari total belanja (Rp '.number_format($total, 0, ',', '.').').',
                ]);
            }

            $transaction = Transaction::create([
                'nomor_transaksi' => Transaction::generateNomor(),
                'tanggal' => now()->toDateString(),
                'user_id' => $user->id,
                'customer_id' => $data['customer_id'] ?? null,
                'kanal' => $data['kanal'],
                'metode_pengiriman' => $isWa ? $data['metode_pengiriman'] : null,
                'nama_pemesan' => $isWa ? $data['nama_pemesan'] : null,
                'nomor_wa' => $isWa ? $data['nomor_wa'] : null,
                'alamat_pengiriman' => $isGosend ? $data['alamat_pengiriman'] : null,
                'tipe_harga' => $data['tipe_harga'],
                'metode_bayar' => $data['metode_bayar'],
                'ongkir' => $ongkir,
                'total_harga' => $total,
                'uang_dibayar' => $dibayar,
                'kembalian' => $dibayar - $total,
                'status' => $isWa ? 'menunggu' : 'selesai',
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
