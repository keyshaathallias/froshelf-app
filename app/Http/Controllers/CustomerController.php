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

        $query = Customer::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nomor_whatsapp', 'like', "%{$search}%")
                    ->orWhere('alamat_pengiriman', 'like', "%{$search}%");
            });
        }

        if (in_array($tipe, ['umum', 'reseller'], true)) {
            $query->where('tipe_pelanggan', $tipe);
        }

        match ($sort) {
            'za' => $query->orderByDesc('nama_pelanggan'),
            'newest' => $query->latest(),
            default => $query->orderBy('nama_pelanggan'),
        };

        $customers = $query->paginate(10)->withQueryString();

        $totalPelanggan = Customer::count();
        $umumCount = Customer::where('tipe_pelanggan', 'umum')->count();
        $resellerCount = Customer::where('tipe_pelanggan', 'reseller')->count();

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
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'tipe_pelanggan' => 'required|in:umum,reseller',
            // Hanya boleh angka, panjang 10 sampai 15 digit
            'nomor_whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'alamat_pengiriman' => 'nullable|string',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.string' => 'Nama pelanggan harus berupa teks.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 255 karakter.',
            'tipe_pelanggan.required' => 'Tipe pelanggan wajib dipilih.',
            'tipe_pelanggan.in' => 'Tipe pelanggan tidak valid.',
            'nomor_whatsapp.regex' => 'Nomor WhatsApp harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
        ]);

        Customer::create($request->all());
        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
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
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'tipe_pelanggan' => 'required|in:umum,reseller',
            'nomor_whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'alamat_pengiriman' => 'nullable|string',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.string' => 'Nama pelanggan harus berupa teks.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 255 karakter.',
            'tipe_pelanggan.required' => 'Tipe pelanggan wajib dipilih.',
            'tipe_pelanggan.in' => 'Tipe pelanggan tidak valid.',
            'nomor_whatsapp.regex' => 'Nomor WhatsApp harus berupa angka (10-15 digit) dan tidak boleh mengandung huruf.',
        ]);

        $customer->update($request->all());
        return redirect()->route('customers.index')->with('success', 'Customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }
}