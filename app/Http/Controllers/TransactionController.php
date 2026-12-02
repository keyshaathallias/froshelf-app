<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('customer')
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('stok_saat_ini', '>', 0)->orderBy('nama_produk')->get();
        $customers = Customer::orderBy('nama_pelanggan')->get();

        // Data ringkas untuk JavaScript (hitung subtotal langsung di form).
        $productMap = $products->mapWithKeys(fn ($p) => [$p->id => [
            'nama' => $p->kode_sku . ' - ' . $p->nama_produk,
            'normal' => (int) $p->harga_normal,
            'reseller' => (int) $p->harga_reseller,
            'stok' => (int) $p->stok_saat_ini,
        ]]);

        $customerMap = $customers->mapWithKeys(fn ($c) => [$c->id => [
            'nama' => $c->nama_pelanggan,
            'tipe' => $c->tipe_pelanggan,
            'wa' => $c->nomor_whatsapp,
            'alamat' => $c->alamat_pengiriman,
        ]]);

        return view('transactions.create', compact('productMap', 'customers', 'customerMap'));
    }

    /**
     * NOTE: validasi inline di bawah nanti dipindah Ergi (F-06) ke StoreTransactionRequest,
     * dan blok hitung/potong stok disempurnakan Ergi (F-05). Kerangkanya sudah atomik
     * supaya alur F-04 bisa langsung dites.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kanal' => ['required', 'in:toko,wa'],
            'tipe_harga' => ['required', 'in:normal,reseller'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'nama_pemesan' => ['required_if:kanal,wa', 'nullable', 'string', 'max:100'],
            'nomor_wa' => ['required_if:kanal,wa', 'nullable', 'string', 'max:20'],
            'metode_pengiriman' => ['required_if:kanal,wa', 'nullable', 'in:ambil,gosend'],
            'alamat_pengiriman' => ['required_if:metode_pengiriman,gosend', 'nullable', 'string'],
            'ongkir' => ['nullable', 'integer', 'min:0'],
            'uang_dibayar' => ['required_if:metode_bayar,tunai', 'nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Tambahkan minimal satu produk.',
            'items.*.product_id.required' => 'Pilih produk pada setiap baris.',
            'items.*.qty.min' => 'Jumlah beli minimal 1.',
            'nama_pemesan.required_if' => 'Nama pemesan wajib diisi untuk pesanan WhatsApp.',
            'nomor_wa.required_if' => 'Nomor WhatsApp wajib diisi untuk pesanan WhatsApp.',
            'metode_pengiriman.required_if' => 'Pilih metode Ambil di Toko atau Kirim GoSend.',
            'alamat_pengiriman.required_if' => 'Alamat kirim wajib diisi untuk pengiriman GoSend.',
            'uang_dibayar.required_if' => 'Isi uang yang dibayar untuk pembayaran tunai.',
        ]);

        $isWa = $data['kanal'] === 'wa';
        $isGosend = $isWa && ($data['metode_pengiriman'] ?? null) === 'gosend';
        $ongkir = $isGosend ? (int) ($data['ongkir'] ?? 0) : 0;

        // Gabungkan baris produk yang sama.
        $items = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('qty'));

        $transaction = DB::transaction(function () use ($data, $items, $isWa, $isGosend, $ongkir, $request) {
            $products = Product::whereIn('id', $items->keys())->lockForUpdate()->get()->keyBy('id');

            $subtotalAll = 0;
            $lines = [];

            foreach ($items as $productId => $qty) {
                $product = $products[$productId];

                if ($qty > $product->stok_saat_ini) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama_produk} tidak cukup (tersisa {$product->stok_saat_ini}, diminta {$qty}).",
                    ]);
                }

                $harga = (int) ($data['tipe_harga'] === 'reseller' ? $product->harga_reseller : $product->harga_normal);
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
            $dibayar = $data['metode_bayar'] === 'tunai' ? (int) $data['uang_dibayar'] : $total;

            if ($dibayar < $total) {
                throw ValidationException::withMessages([
                    'uang_dibayar' => 'Uang yang dibayar kurang dari total belanja.',
                ]);
            }

            $transaction = Transaction::create([
                'nomor_transaksi' => Transaction::generateNomor(),
                'tanggal' => now()->toDateString(),
                'user_id' => $request->user()->id,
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
                // Transaksi di toko langsung selesai; pesanan WA mulai dari "menunggu".
                'status' => $isWa ? 'menunggu' : 'selesai',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $transaction->details()->createMany($lines);

            foreach ($lines as $line) {
                $products[$line['product_id']]->decrement('stok_saat_ini', $line['qty']);
            }

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->nomor_transaksi} berhasil disimpan.");
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['details.product', 'customer', 'user']);

        return view('transactions.show', compact('transaction'));
    }
}
