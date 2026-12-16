<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $termin = (string) $request->query('termin', '');
        $sort = (string) $request->query('sort', 'az');

        $query = Supplier::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_supplier', 'like', "%{$search}%")
                    ->orWhere('nomor_telepon', 'like', "%{$search}%")
                    ->orWhere('produk_dipasok', 'like', "%{$search}%");
            });
        }

        if (in_array($termin, ['tunai', 'transfer', 'tempo'], true)) {
            $query->where('termin_pembayaran', $termin);
        }

        match ($sort) {
            'za' => $query->orderByDesc('nama_supplier'),
            'newest' => $query->latest(),
            default => $query->orderBy('nama_supplier'),
        };

        $suppliers = $query->paginate(10)->withQueryString();

        $totalSupplier = Supplier::count();
        $tunaiTransferCount = Supplier::whereIn('termin_pembayaran', ['tunai', 'transfer'])->count();
        $tempoCount = Supplier::where('termin_pembayaran', 'tempo')->count();

        return view('suppliers.index', compact(
            'suppliers',
            'totalSupplier',
            'tunaiTransferCount',
            'tempoCount'
        ));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            // Hanya boleh angka, panjang 10 sampai 15 digit
            'nomor_telepon' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'produk_dipasok' => 'nullable|string',
            'termin_pembayaran' => 'required|in:tunai,transfer,tempo',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.string' => 'Nama supplier harus berupa teks.',
            'nama_supplier.max' => 'Nama supplier maksimal 255 karakter.',
            'nomor_telepon.regex' => 'Nomor telepon harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
            'termin_pembayaran.required' => 'Termin pembayaran wajib dipilih.',
            'termin_pembayaran.in' => 'Termin pembayaran tidak valid.',
        ]);

        Supplier::create($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'nomor_telepon' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'produk_dipasok' => 'nullable|string',
            'termin_pembayaran' => 'required|in:tunai,transfer,tempo',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.string' => 'Nama supplier harus berupa teks.',
            'nama_supplier.max' => 'Nama supplier maksimal 255 karakter.',
            'nomor_telepon.regex' => 'Nomor telepon harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
            'termin_pembayaran.required' => 'Termin pembayaran wajib dipilih.',
            'termin_pembayaran.in' => 'Termin pembayaran tidak valid.',
        ]);

        $supplier->update($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }
}