@extends('layouts.app')

@section('content')
@php
    $currentSort = request('sort');
    $currentDir = strtolower(request('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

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

<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-semibold text-gray-900">Transaksi</h1>
        <a href="{{ route('transactions.create') }}"
           class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
            Transaksi baru
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('transactions.index') }}" class="rounded-lg border border-gray-200 bg-white p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="search" class="mb-1 block text-xs font-medium text-gray-600">Cari Nomor / Pemesan</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="FS-20261205 atau nama pemesan"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>

            <div>
                <label for="kanal" class="mb-1 block text-xs font-medium text-gray-600">Kanal</label>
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
                <label for="tipe_harga" class="mb-1 block text-xs font-medium text-gray-600">Tipe Harga</label>
                <select id="tipe_harga" name="tipe_harga" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua tipe</option>
                    <option value="normal" @selected(request('tipe_harga') === 'normal')>Normal</option>
                    <option value="reseller" @selected(request('tipe_harga') === 'reseller')>Reseller</option>
                </select>
            </div>

            <div>
                <label for="status" class="mb-1 block text-xs font-medium text-gray-600">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua status</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                    <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                    <option value="siap_diambil_dikirim" @selected(request('status') === 'siap_diambil_dikirim')>Siap Diambil / Dikirim</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                </select>
            </div>

            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Dari</label>
                <input
                    type="date"
                    id="tanggal_dari"
                    name="tanggal_dari"
                    value="{{ request('tanggal_dari') }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>

            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-gray-600">Tanggal Sampai</label>
                <input
                    type="date"
                    id="tanggal_sampai"
                    name="tanggal_sampai"
                    value="{{ request('tanggal_sampai') }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>
        </div>

        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <input type="hidden" name="direction" value="{{ $currentDir }}">
        @endif

        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                Terapkan Filter
            </button>
            <a href="{{ route('transactions.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">
                        <a href="{{ $sortUrl('nomor_transaksi') }}" class="inline-flex items-center gap-1 hover:text-sky-700">
                            <span>Nomor</span>
                            <span class="text-xs">{{ $sortIndicator('nomor_transaksi') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 font-medium">
                        <a href="{{ $sortUrl('tanggal') }}" class="inline-flex items-center gap-1 hover:text-sky-700">
                            <span>Tanggal</span>
                            <span class="text-xs">{{ $sortIndicator('tanggal') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 font-medium">
                        <a href="{{ $sortUrl('kanal') }}" class="inline-flex items-center gap-1 hover:text-sky-700">
                            <span>Kanal</span>
                            <span class="text-xs">{{ $sortIndicator('kanal') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 font-medium">
                        <a href="{{ $sortUrl('nama_pemesan') }}" class="inline-flex items-center gap-1 hover:text-sky-700">
                            <span>Pemesan</span>
                            <span class="text-xs">{{ $sortIndicator('nama_pemesan') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-right font-medium">
                        <a href="{{ $sortUrl('total_harga') }}" class="inline-flex items-center justify-end gap-1 hover:text-sky-700">
                            <span>Total</span>
                            <span class="text-xs">{{ $sortIndicator('total_harga') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 font-medium">
                        <a href="{{ $sortUrl('status') }}" class="inline-flex items-center gap-1 hover:text-sky-700">
                            <span>Status</span>
                            <span class="text-xs">{{ $sortIndicator('status') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($transactions as $trx)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $trx->nomor_transaksi }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $trx->tanggal->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">
                            {{ $trx->kanal === 'wa' ? 'WhatsApp' : 'Toko' }}
                            @if ($trx->metode_pengiriman)
                                <span class="text-gray-400">({{ $trx->metode_pengiriman === 'gosend' ? 'GoSend' : 'Ambil di toko' }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $trx->nama_pemesan ?? $trx->customer?->nama_pelanggan ?? 'Umum' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-gray-900">Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $trx->statusBadgeClass() }}">{{ $trx->statusLabel() }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('transactions.show', $trx) }}" class="text-sky-700 hover:underline">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada transaksi yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $transactions->links() }}
</div>
@endsection