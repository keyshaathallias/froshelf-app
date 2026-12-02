@extends('layouts.app')

@section('content')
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

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Nomor</th>
                    <th class="px-4 py-3 font-medium">Tanggal</th>
                    <th class="px-4 py-3 font-medium">Kanal</th>
                    <th class="px-4 py-3 font-medium">Pemesan</th>
                    <th class="px-4 py-3 text-right font-medium">Total</th>
                    <th class="px-4 py-3 font-medium">Status</th>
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
                            Belum ada transaksi. Klik "Transaksi baru" untuk mencatat penjualan pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $transactions->links() }}
</div>
@endsection
