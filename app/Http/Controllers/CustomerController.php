<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $tipe = (string) $request->query('tipe', '');
        $sort = (string) $request->query('sort', 'az');

        $query = Customer::where('tipe_pelanggan', 'reseller');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nomor_whatsapp', 'like', "%{$search}%")
                    ->orWhere('alamat_pengiriman', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'za' => $query->orderByDesc('nama_pelanggan'),
            'newest' => $query->latest(),
            default => $query->orderBy('nama_pelanggan'),
        };

        $customers = $query->paginate(10)->withQueryString();

        $resellerCount = Customer::where('tipe_pelanggan', 'reseller')->count();
        $totalPelanggan = $resellerCount;
        $umumCount = 0;

        return view('customers.index', compact(
            'customers',
            'totalPelanggan',
            'umumCount',
            'resellerCount'
        ));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            // Hanya boleh angka, panjang 10 sampai 15 digit
            'nomor_whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'alamat_pengiriman' => 'nullable|string',
        ], [
            'nama_pelanggan.required' => 'Nama reseller wajib diisi.',
            'nama_pelanggan.string' => 'Nama reseller harus berupa teks.',
            'nama_pelanggan.max' => 'Nama reseller maksimal 255 karakter.',
            'nomor_whatsapp.regex' => 'Nomor WhatsApp harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
        ]);

        $validated['tipe_pelanggan'] = 'reseller';
        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Reseller berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'alamat_pengiriman' => 'nullable|string',
        ], [
            'nama_pelanggan.required' => 'Nama reseller wajib diisi.',
            'nama_pelanggan.string' => 'Nama reseller harus berupa teks.',
            'nama_pelanggan.max' => 'Nama reseller maksimal 255 karakter.',
            'nomor_whatsapp.regex' => 'Nomor WhatsApp harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
        ]);

        $validated['tipe_pelanggan'] = 'reseller';
        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Data reseller berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }
}