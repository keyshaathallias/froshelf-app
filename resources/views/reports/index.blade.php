@extends('layouts.app')

@section('content')
@php
    $queryParams = request()->except(['page']);
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Rekap Laporan</h1>
            <p class="text-sm text-gray-500">Ringkasan transaksi, metode bayar, kanal, serta status stok &amp; expired produk.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('reports.export.csv', $queryParams) }}"
               class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Export CSV
            </a>
            <a href="{{ route('reports.export.pdf', $queryParams) }}"
               class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                Export PDF
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="rounded-lg border border-gray-200 bg-white p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Dari</label>
                <input type="date" id="tanggal_dari" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Sampai</label>
                <input type="date" id="tanggal_sampai" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label for="kanal" class="mb-1 block text-xs font-medium text-gray-600">Kanal Transaksi</label>
                <select id="kanal" name="kanal" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua kanal</option>
                    <option value="kasir" @selected(request('kanal') === 'kasir')>Toko (Kasir)</option>
                    <option value="wa" @selected(request('kanal') === 'wa')>WhatsApp</option>
                </select>
            </div>

            <div>
                <label for="metode_bayar" class="mb-1 block text-xs font-medium text-gray-600">Metode Bayar</label>
                <select id="metode_bayar" name="metode_bayar" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua metode</option>
                    <option value="tunai" @selected(request('metode_bayar') === 'tunai')>Tunai</option>
                    <option value="qris" @selected(request('metode_bayar') === 'qris')>QRIS</option>
                    <option value="transfer" @selected(request('metode_bayar') === 'transfer')>Transfer</option>
                </select>
            </div>

            <div>
                <label for="category_id" class="mb-1 block text-xs font-medium text-gray-600">Kategori Produk</label>
                <select id="category_id" name="category_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="lokasi_penyimpanan" class="mb-1 block text-xs font-medium text-gray-600">Lokasi Penyimpanan</label>
                <select id="lokasi_penyimpanan" name="lokasi_penyimpanan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua lokasi</option>
                    @foreach(['Freezer 1', 'Freezer 2', 'Gudang Kering'] as $lokasi)
                        <option value="{{ $lokasi }}" @selected(request('lokasi_penyimpanan') === $lokasi)>{{ $lokasi }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status_stok" class="mb-1 block text-xs font-medium text-gray-600">Status Stok</label>
                <select id="status_stok" name="status_stok" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua stok</option>
                    <option value="aman" @selected(request('status_stok') === 'aman')>Aman</option>
                    <option value="menipis" @selected(request('status_stok') === 'menipis')>Menipis</option>
                    <option value="habis" @selected(request('status_stok') === 'habis')>Habis</option>
                </select>
            </div>

            <div>
                <label for="status_expired" class="mb-1 block text-xs font-medium text-gray-600">Status Expired</label>
                <select id="status_expired" name="status_expired" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua tanggal</option>
                    <option value="aman" @selected(request('status_expired') === 'aman')>Aman (&gt; 7 Hari)</option>
                    <option value="segera_expired" @selected(request('status_expired') === 'segera_expired')>Segera Expired (&le; 7 Hari)</option>
                    <option value="expired" @selected(request('status_expired') === 'expired')>Sudah Expired</option>
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                Terapkan Filter
            </button>
            <a href="{{ route('reports.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                Reset
            </a>
        </div>
    </form>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <p class="text-xs font-medium text-gray-500">Total Omzet</p>
            <p class="mt-1 text-xl font-semibold text-gray-900">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ $jumlahTransaksi }} transaksi</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <p class="text-xs font-medium text-gray-500">Status Stok Produk</p>
            <div class="mt-2 space-y-1 text-xs text-gray-700">
                <div class="flex justify-between"><span>Aman</span><span class="font-semibold text-emerald-700">{{ $rekapStok['aman'] }}</span></div>
                <div class="flex justify-between"><span>Menipis</span><span class="font-semibold text-amber-700">{{ $rekapStok['menipis'] }}</span></div>
                <div class="flex justify-between"><span>Habis</span><span class="font-semibold text-red-700">{{ $rekapStok['habis'] }}</span></div>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <p class="text-xs font-medium text-gray-500">Status Expired Produk</p>
            <div class="mt-2 space-y-1 text-xs text-gray-700">
                <div class="flex justify-between"><span>Aman (&gt; 7 hari)</span><span class="font-semibold text-emerald-700">{{ $rekapExpired['aman'] }}</span></div>
                <div class="flex justify-between"><span>Segera Expired (&le; 7 hari)</span><span class="font-semibold text-amber-700">{{ $rekapExpired['segera_expired'] }}</span></div>
                <div class="flex justify-between"><span>Sudah Expired</span><span class="font-semibold text-red-700">{{ $rekapExpired['expired'] }}</span></div>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <p class="text-xs font-medium text-gray-500">Rekap Metode Bayar</p>
            <div class="mt-2 space-y-1 text-xs text-gray-700">
                @forelse($rekapMetodeBayar as $row)
                    <div class="flex justify-between">
                        <span class="uppercase">{{ $row['metode'] }} ({{ $row['jumlah'] }})</span>
                        <span class="font-semibold">Rp{{ number_format($row['total'], 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-gray-400">Tidak ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4">
        <h2 class="mb-3 text-sm font-semibold text-gray-800">Rekap per Kanal</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($rekapKanal as $row)
                <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 text-sm">
                    <div>
                        <span class="font-medium text-gray-800">{{ $row['kanal'] === 'wa' ? 'WhatsApp' : ($row['kanal'] === 'kasir' ? 'Toko (Kasir)' : strtoupper($row['kanal'])) }}</span>
                        <span class="ml-1 text-xs text-gray-500">({{ $row['jumlah'] }} trx)</span>
                    </div>
                    <span class="font-semibold text-gray-900">Rp{{ number_format($row['total'], 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada data transaksi sesuai filter.</p>
            @endforelse
        </div>
    </div>

    <div class="space-y-2">
        <h2 class="text-base font-semibold text-gray-900">Rincian Transaksi ({{ $transactions->count() }})</h2>
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nomor</th>
                        <th class="px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Kanal</th>
                        <th class="px-4 py-3 font-medium">Pemesan</th>
                        <th class="px-4 py-3 font-medium">Metode Bayar</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $trx->nomor_transaksi }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ optional($trx->tanggal)->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $trx->kanal === 'wa' ? 'WhatsApp' : 'Toko' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $trx->nama_pemesan ?? $trx->customer?->nama_pelanggan ?? 'Umum' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 uppercase text-xs font-medium text-gray-700">{{ $trx->metode_bayar ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $trx->statusBadgeClass() }}">{{ $trx->statusLabel() }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-medium text-gray-900">Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">Tidak ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-2">
        <h2 class="text-base font-semibold text-gray-900">Rincian Stok &amp; Expired Produk ({{ $products->count() }})</h2>
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">SKU</th>
                        <th class="px-4 py-3 font-medium">Nama Produk</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Lokasi</th>
                        <th class="px-4 py-3 font-medium">Stok</th>
                        <th class="px-4 py-3 font-medium">Expired</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $prod)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-gray-700">{{ $prod->kode_sku }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $prod->nama_produk }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $prod->category?->nama_kategori ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $prod->lokasi_penyimpanan }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <span class="rounded px-2 py-0.5 text-xs font-medium {{ $prod->stok_saat_ini <= $prod->stok_minimum ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $prod->stok_saat_ini }} (min {{ $prod->stok_minimum }})
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ optional($prod->tanggal_expired)->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection