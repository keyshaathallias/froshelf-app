<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $lokasi = (string) $request->query('lokasi', '');
        $categoryId = $request->query('category_id');
        $kisaranHarga = (string) $request->query('harga', '');
        $statusStok = (string) $request->query('status_stok', '');
        $statusExpired = (string) $request->query('status_expired', '');
        $defaultSort = $statusExpired === 'dekat_30' ? 'expired_asc' : ($statusStok === 'menipis' ? 'stok_asc' : 'nama_asc');
        $sort = (string) $request->query('sort', $defaultSort);

        $query = Product::with('category');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_sku', 'like', "%{$search}%");
            });
        }

        if (in_array($lokasi, ['Freezer 1', 'Freezer 2', 'Gudang Kering'], true)) {
            $query->where('lokasi_penyimpanan', $lokasi);
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        match ($statusStok) {
            'habis' => $query->where('stok_saat_ini', '<=', 0),
            'menipis' => $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum'),
            'aman' => $query->whereColumn('stok_saat_ini', '>', 'stok_minimum'),
            default => null,
        };

        match ($statusExpired) {
            'expired' => $query->whereNotNull('tanggal_expired')->whereDate('tanggal_expired', '<', now()->toDateString()),
            'dekat_30' => $query->whereNotNull('tanggal_expired')->whereDate('tanggal_expired', '<=', now()->addDays(30)->toDateString()),
            'segera_expired' => $query->whereNotNull('tanggal_expired')->whereBetween('tanggal_expired', [now()->toDateString(), now()->addDays(7)->toDateString()]),
            'aman' => $query->whereNotNull('tanggal_expired')->whereDate('tanggal_expired', '>', now()->addDays(30)->toDateString()),
            default => null,
        };

        match ($kisaranHarga) {
            'lt_20000' => $query->where('harga_normal', '<', 20000),
            '20000_40000' => $query->whereBetween('harga_normal', [20000, 40000]),
            'gt_40000' => $query->where('harga_normal', '>', 40000),
            default => null,
        };

        match ($sort) {
            'nama_desc' => $query->orderByDesc('nama_produk')->orderByDesc('id'),
            'harga_asc' => $query->orderBy('harga_normal')->orderBy('nama_produk'),
            'harga_desc' => $query->orderByDesc('harga_normal')->orderBy('nama_produk'),
            'stok_asc' => $query->orderBy('stok_saat_ini')->orderBy('nama_produk'),
            'expired_asc' => $query->orderBy('tanggal_expired')->orderBy('nama_produk'),
            default => $query->orderBy('nama_produk')->orderBy('id'),
        };

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();

        $totalSku = Product::count();
        $totalLokasi = Product::distinct('lokasi_penyimpanan')->count('lokasi_penyimpanan');
        $stokMenipisCount = Product::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count();
        $mendekatiExpiredCount = Product::whereNotNull('tanggal_expired')
            ->whereDate('tanggal_expired', '<=', now()->addDays(30)->toDateString())
            ->count();

        return view('products.index', compact(
            'products',
            'categories',
            'totalSku',
            'totalLokasi',
            'stokMenipisCount',
            'mendekatiExpiredCount'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['gambar'] = $request->file('gambar')->store('products', 'public');

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($product->gambar && str_starts_with($product->gambar, 'products/')) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            unset($data['gambar']);
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Soft delete: foto produk tetap dipertahankan agar histori transaksi & nota lama tetap utuh
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dinonaktifkan (riwayat transaksi tetap terjaga).');
    }
}
