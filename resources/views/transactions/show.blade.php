@extends('layouts.app')

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $next = $transaction->nextStatus();
    $currentIndex = array_search($transaction->status, \App\Models\Transaction::STATUS_FLOW, true);
@endphp
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">{{ $transaction->nomor_transaksi }}</h1>
            <p class="text-sm text-gray-500">
                {{ $transaction->tanggal->format('d/m/Y') }} · dicatat oleh {{ $transaction->user->name ?? '-' }}
            </p>
        </div>
        <a href="{{ route('transactions.index') }}" class="text-sm text-sky-700 hover:underline">Kembali ke daftar</a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif

    @if ($transaction->kanal === 'wa')
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <h2 class="mb-3 text-sm font-medium text-gray-900">Status pesanan</h2>
            <ol class="flex flex-wrap gap-2">
                @foreach (\App\Models\Transaction::STATUS_FLOW as $i => $step)
                    <li class="rounded-full px-3 py-1 text-xs font-medium
                        {{ $i <= $currentIndex ? 'bg-sky-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                        {{ $transaction->statusLabel($step) }}
                    </li>
                @endforeach
            </ol>

            @if ($next)
                <form method="POST" action="{{ route('transactions.status.update', $transaction) }}" class="mt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        Ubah status ke {{ $transaction->statusLabel($next) }}
                    </button>
                </form>
            @else
                <p class="mt-3 text-sm text-emerald-700">Pesanan sudah selesai.</p>
            @endif
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 text-sm">
            <h2 class="mb-3 font-medium text-gray-900">Informasi</h2>
            <dl class="grid grid-cols-[8rem_1fr] gap-y-2 text-gray-600">
                <dt>Kanal</dt><dd>{{ $transaction->kanal === 'wa' ? 'Pesanan WhatsApp' : 'Transaksi di toko' }}</dd>
                @if ($transaction->kanal === 'wa')
                    <dt>Pemesan</dt><dd>{{ $transaction->nama_pemesan }}</dd>
                    <dt>Nomor WA</dt><dd>{{ $transaction->nomor_wa }}</dd>
                    <dt>Pengiriman</dt><dd>{{ $transaction->metode_pengiriman === 'gosend' ? 'Kirim GoSend' : 'Ambil di toko' }}</dd>
                    @if ($transaction->alamat_pengiriman)
                        <dt>Alamat kirim</dt><dd>{{ $transaction->alamat_pengiriman }}</dd>
                    @endif
                @endif
                <dt>Tipe harga</dt><dd>{{ ucfirst($transaction->tipe_harga) }}</dd>
                <dt>Pembayaran</dt><dd>{{ strtoupper($transaction->metode_bayar) }}</dd>
                @if ($transaction->catatan)
                    <dt>Catatan</dt><dd>{{ $transaction->catatan }}</dd>
                @endif
            </dl>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 text-sm">
            <h2 class="mb-3 font-medium text-gray-900">Pembayaran</h2>
            <dl class="grid grid-cols-[8rem_1fr] gap-y-2 text-gray-600">
                <dt>Ongkir</dt><dd>{{ $rp($transaction->ongkir) }}</dd>
                <dt>Total</dt><dd class="font-medium text-gray-900">{{ $rp($transaction->total_harga) }}</dd>
                <dt>Dibayar</dt><dd>{{ $rp($transaction->uang_dibayar) }}</dd>
                <dt>Kembalian</dt><dd>{{ $rp($transaction->kembalian) }}</dd>
            </dl>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Produk</th>
                    <th class="px-4 py-3 text-right font-medium">Harga</th>
                    <th class="px-4 py-3 text-right font-medium">Jumlah</th>
                    <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($transaction->details as $d)
                    <tr>
                        <td class="px-4 py-3 text-gray-900">{{ $d->product->nama_produk ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-gray-600">{{ $rp($d->harga_satuan) }}</td>
                        <td class="px-4 py-3 text-right text-gray-600">{{ $d->qty }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-gray-900">{{ $rp($d->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
