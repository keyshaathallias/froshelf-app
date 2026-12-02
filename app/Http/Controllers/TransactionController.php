<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransaksiService;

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
     * Simpan transaksi menggunakan FormRequest validasi (F-06) & TransaksiService atomik (F-05).
     */
    public function store(StoreTransaksiRequest $request, TransaksiService $service)
    {
        $transaction = $service->proses($request->validated(), $request->user());

        return redirect()->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->nomor_transaksi} berhasil disimpan.");
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['details.product', 'customer', 'user']);

        return view('transactions.show', compact('transaction'));
    }
}
