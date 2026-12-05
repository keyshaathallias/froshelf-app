@extends('layouts.app')

@section('content')
@php
    $currentSort = request('sort');
    $currentDir = strtolower(request('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

    $sortUrl = function (string $column) use ($currentSort, $currentDir) {
        $nextDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery([
            'sort' => $column,
            'direction' => $nextDir,
        ]);
    };

    $sortIndicator = function (string $column) use ($currentSort, $currentDir) {
        if ($currentSort !== $column) {
            return '↕';
        }
        return $currentDir === 'asc' ? '↑' : '↓';
    };
@endphp

<div class="p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Data Produk</h1>
        @if(auth()->user()->isPemilik())
            <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-center">+ Tambah Produk</a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('products.index') }}" class="bg-white p-4 rounded shadow mb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari SKU / Nama</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Contoh: SKU-01 atau Nugget"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="category_id" class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="lokasi_penyimpanan" class="block text-xs font-medium text-gray-600 mb-1">Lokasi Penyimpanan</label>
                <select
                    id="lokasi_penyimpanan"
                    name="lokasi_penyimpanan"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Lokasi</option>
                    @foreach(['Freezer 1', 'Freezer 2', 'Gudang Kering'] as $lokasi)
                        <option value="{{ $lokasi }}" @selected(request('lokasi_penyimpanan') === $lokasi)>
                            {{ $lokasi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status_stok" class="block text-xs font-medium text-gray-600 mb-1">Status Stok</label>
                <select
                    id="status_stok"
                    name="status_stok"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Stok</option>
                    <option value="aman" @selected(request('status_stok') === 'aman')>Aman (&gt; Minimum)</option>
                    <option value="menipis" @selected(request('status_stok') === 'menipis')>Menipis (&le; Minimum)</option>
                    <option value="habis" @selected(request('status_stok') === 'habis')>Habis (0)</option>
                </select>
            </div>

            <div>
                <label for="status_expired" class="block text-xs font-medium text-gray-600 mb-1">Status Expired</label>
                <select
                    id="status_expired"
                    name="status_expired"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Tanggal</option>
                    <option value="aman" @selected(request('status_expired') === 'aman')>Aman (&gt; 7 Hari)</option>
                    <option value="segera_expired" @selected(request('status_expired') === 'segera_expired')>Segera Expired (&le; 7 Hari)</option>
                    <option value="expired" @selected(request('status_expired') === 'expired')>Sudah Expired</option>
                </select>
            </div>
        </div>

        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <input type="hidden" name="direction" value="{{ $currentDir }}">
        @endif

        <div class="flex flex-wrap items-center gap-2 mt-3 pt-3 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                Terapkan Filter
            </button>
            <a href="{{ route('products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('kode_sku') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>SKU</span>
                            <span class="text-xs">{{ $sortIndicator('kode_sku') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('nama_produk') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Nama Produk</span>
                            <span class="text-xs">{{ $sortIndicator('nama_produk') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('harga_normal') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Harga Normal</span>
                            <span class="text-xs">{{ $sortIndicator('harga_normal') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('harga_reseller') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Harga Reseller</span>
                            <span class="text-xs">{{ $sortIndicator('harga_reseller') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('stok_saat_ini') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Stok</span>
                            <span class="text-xs">{{ $sortIndicator('stok_saat_ini') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('lokasi_penyimpanan') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Lokasi</span>
                            <span class="text-xs">{{ $sortIndicator('lokasi_penyimpanan') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">
                        <a href="{{ $sortUrl('tanggal_expired') }}" class="inline-flex items-center gap-1 hover:text-blue-600">
                            <span>Expired</span>
                            <span class="text-xs">{{ $sortIndicator('tanggal_expired') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs">{{ $prod->kode_sku }}</td>
                    <td class="px-4 py-3 font-medium">{{ $prod->nama_produk }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $prod->category->nama_kategori ?? '-' }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($prod->harga_normal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($prod->harga_reseller, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded {{ $prod->stok_saat_ini <= $prod->stok_minimum ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $prod->stok_saat_ini }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $prod->lokasi_penyimpanan }}</td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($prod->tanggal_expired)->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-3">
                            <a href="{{ route('products.show', $prod) }}" class="text-gray-600 hover:underline">Lihat</a>
                            @if(auth()->user()->isPemilik())
                                <a href="{{ route('products.edit', $prod) }}" class="text-blue-600 hover:underline">Ubah</a>
                                <form action="{{ route('products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">Tidak ada data produk yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection