<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransaksiService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        Transaction::expireStaleOrders();

        $search = trim((string) $request->query('search', ''));
        $kanal = (string) $request->query('kanal', '');
        $bayar = (string) $request->query('metode_bayar', '');
        $status = (string) $request->query('status', '');
        $sort = (string) $request->query('sort', 'newest');

        $query = Transaction::with(['customer', 'details.product']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhere('pickup_code', 'like', "%{$search}%")
                    ->orWhere('nama_pemesan', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($cust) => $cust->where('nama_pelanggan', 'like', "%{$search}%"));
            });
        }

        if (in_array($kanal, ['toko', 'wa', 'web'], true)) {
            $query->where('kanal', $kanal);
        }

        if (in_array($bayar, ['tunai', 'transfer', 'qris'], true)) {
            $query->where('metode_bayar', $bayar);
        }

        if (in_array($status, ['menunggu', 'siap_diambil_dikirim', 'selesai', 'dibatalkan'], true)) {
            $query->where('status', $status);
        }

        match ($sort) {
            'oldest' => $query->orderBy('tanggal')->orderBy('id'),
            'highest' => $query->orderByDesc('total_harga')->orderByDesc('id'),
            default => $query->latest('tanggal')->latest('id'),
        };

        $transactions = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'menunggu' => Transaction::where('status', 'menunggu')->count(),
            'siap_diambil_dikirim' => Transaction::where('status', 'siap_diambil_dikirim')->count(),
            'selesai_hari_ini' => Transaction::where('status', 'selesai')->whereDate('tanggal', today())->count(),
            'dibatalkan' => Transaction::where('status', 'dibatalkan')->count(),
        ];

        return view('transactions.index', compact('transactions', 'statusCounts'));
    }

    public function create()
    {
        $products = Product::where('stok_saat_ini', '>', 0)->orderBy('nama_produk')->get();
        $customers = Customer::where('tipe_pelanggan', 'reseller')->orderBy('nama_pelanggan')->get();

        // Data ringkas untuk JavaScript (hitung subtotal langsung di form).
        $productMap = $products->mapWithKeys(fn ($p) => [$p->id => [
            'nama' => $p->kode_sku . ' - ' . $p->nama_produk,
            'nama_produk' => $p->nama_produk,
            'sku' => $p->kode_sku,
            'lokasi' => $p->lokasi_penyimpanan,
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
