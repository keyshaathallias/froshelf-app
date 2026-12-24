@extends('layouts.app')

@section('title', $transaction->nomor_transaksi)
@section('page_title', 'Kasir & Transaksi')

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $next = $transaction->nextStatus();
        $currentIndex = array_search($transaction->status, \App\Models\Transaction::STATUS_FLOW, true);
        $isRemote = $transaction->isRemoteOrder();
    @endphp

    {{-- 1. Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
            <a href="{{ route('transactions.index') }}"
               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Kasir &amp; Transaksi</span>
            </a>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="font-mono text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                    {{ $transaction->nomor_transaksi }}
                </h1>
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[12px] font-semibold {{ $transaction->kanalBadgeClass() }}">
                    {{ $transaction->kanalLabel() }}
                </span>
                @if ($transaction->pickup_code)
                    <span class="rounded-full bg-[#0F172A] px-2.5 py-0.5 font-mono text-[12px] font-semibold text-white">
                        {{ $transaction->pickup_code }}
                    </span>
                @endif
            </div>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                {{ $transaction->tanggal->format('d/m/Y') }} · dicatat oleh {{ $transaction->user?->name ?? 'Pelanggan Mandiri (Online)' }}
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0 print:hidden">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.28)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>
                <span>Cetak / Simpan Nota</span>
            </button>
            <a href="{{ route('transactions.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- 2. Remote Order Status Flow --}}
    @if ($isRemote)
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-[16px] font-bold text-[#0F172A]">Status Pesanan</h2>
                <span class="rounded-full px-3 py-1 text-[12px] font-semibold {{ $transaction->statusBadgeClass() }}">
                    {{ $transaction->statusLabel() }}
                </span>
            </div>

            <ol class="flex flex-wrap gap-2">
                @foreach (\App\Models\Transaction::STATUS_FLOW as $i => $step)
                    <li class="rounded-full px-3.5 py-1.5 text-[12px] font-semibold
                        {{ $currentIndex !== false && $i <= $currentIndex ? 'bg-[#2563EB] text-white' : 'bg-[#F1F5F9] text-[#64748B]' }}">
                        {{ $transaction->statusLabel($step) }}
                    </li>
                @endforeach
            </ol>

            @if ($next)
                <form method="POST" action="{{ route('transactions.status.update', $transaction) }}" class="space-y-4 border-t border-[#E2E8F0] pt-4">
                    @csrf
                    @method('PATCH')

                    @if ($next === 'siap_diambil_dikirim' && $transaction->metode_pengiriman === 'gosend')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="courier_info" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Nama Kurir / Driver (GoSend / Grab / Lalamove)</label>
                                <input id="courier_info"
                                       name="courier_info"
                                       type="text"
                                       value="{{ old('courier_info', $transaction->courier_info) }}"
                                       placeholder="Contoh: GoSend - Budi (B 1234 XYZ)"
                                       class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                            </div>
                            <div>
                                <label for="ongkir_update" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">Ongkir Kurir (Rp)</label>
                                <input id="ongkir_update"
                                       name="ongkir"
                                       type="number"
                                       min="0"
                                       value="{{ old('ongkir', $transaction->ongkir) }}"
                                       class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                            Ubah status ke {{ $transaction->statusLabel($next) }}
                        </button>

                        @if ($transaction->metode_pengiriman === 'ambil' && $transaction->pickup_code)
                            <a href="{{ route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi]) }}"
                               target="_blank"
                               class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                                Lihat Halaman Bukti &amp; QR
                            </a>
                        @endif
                    </div>
                </form>

                @if ($transaction->metode_pengiriman === 'ambil' && $transaction->pickup_code && $transaction->status !== 'selesai')
                    <form method="POST" action="{{ route('transactions.verify_pickup') }}" class="pt-1">
                        @csrf
                        <input type="hidden" name="pickup_code" value="{{ $transaction->pickup_code }}">
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl border border-[#A7F3D0] bg-[#DCFCE7] hover:bg-[#BBF7D0] text-[#047857] text-[13px] font-semibold transition-colors">
                            Verifikasi Pick-Up ({{ $transaction->pickup_code }}) &amp; Tandai Selesai
                        </button>
                    </form>
                @endif
            @else
                <p class="text-[13px] font-semibold text-[#047857]">Pesanan sudah selesai.</p>
            @endif
        </section>
    @endif

    {{-- 3. Order Info & Payment Summary --}}
    <div class="grid gap-6 md:grid-cols-2">
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">Informasi Pesanan</h2>
            <dl class="grid grid-cols-[9.5rem_1fr] gap-y-2.5 text-[13px] text-[#475569]">
                <dt>Kanal</dt><dd class="font-semibold text-[#0F172A]">{{ $transaction->kanalLabel() }}</dd>
                @if ($isRemote)
                    <dt>Pemesan</dt><dd class="font-semibold text-[#0F172A]">{{ $transaction->nama_pemesan }}</dd>
                    <dt>Nomor WA</dt><dd class="tabular-nums">{{ $transaction->nomor_wa }}</dd>
                    <dt>Pengiriman</dt><dd>{{ $transaction->metode_pengiriman === 'gosend' ? 'Kirim Kurir (GoSend/Driver)' : 'Ambil di Toko (Pick-Up)' }}</dd>
                    @if ($transaction->pickup_code)
                        <dt>Kode Pick-Up</dt><dd class="font-mono font-bold text-[#2563EB]">{{ $transaction->pickup_code }}</dd>
                    @endif
                    @if ($transaction->alamat_pengiriman)
                        <dt>Alamat kirim</dt><dd>{{ $transaction->alamat_pengiriman }}@if($transaction->jarak_km !== null) <span class="text-xs font-semibold text-[#2563EB]">({{ number_format((float) $transaction->jarak_km, 1, ',', '.') }} km)</span>@endif</dd>
                    @endif
                    @if ($transaction->courier_info)
                        <dt>Info Kurir</dt><dd class="font-semibold text-[#0F172A]">{{ $transaction->courier_info }}</dd>
                    @endif
                @endif
                <dt>Tipe harga</dt><dd>{{ ucfirst($transaction->tipe_harga) }}</dd>
                <dt>Pembayaran</dt><dd>{{ $transaction->kanal === 'web' && $transaction->metode_bayar === 'tunai' ? 'Bayar di Toko (Tunai)' : strtoupper($transaction->metode_bayar) }}</dd>
                @if ($transaction->catatan)
                    <dt>Catatan</dt><dd>{{ $transaction->catatan }}</dd>
                @endif
            </dl>
        </section>

        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">Ringkasan Pembayaran</h2>
            <dl class="grid grid-cols-[9.5rem_1fr] gap-y-2.5 text-[13px] text-[#475569]">
                <dt>PPN (11%)</dt><dd class="tabular-nums text-[#0F172A]">{{ $rp((int) ($transaction->pajak ?? 0)) }}</dd>
                <dt>Ongkir</dt><dd class="tabular-nums text-[#0F172A]">{{ $rp($transaction->ongkir) }}</dd>
                <dt>Total Tagihan</dt><dd class="text-[16px] font-extrabold text-[#2563EB] tabular-nums">{{ $rp($transaction->total_harga) }}</dd>
                <dt>Dibayar</dt><dd class="tabular-nums text-[#0F172A]">{{ $rp($transaction->uang_dibayar) }}</dd>
                <dt>Kembalian</dt><dd class="tabular-nums text-[#0F172A]">{{ $rp($transaction->kembalian) }}</dd>
                @if ($transaction->bank_tujuan)
                    <dt>Bank Tujuan</dt><dd class="font-semibold text-[#0F172A]">Bank {{ $transaction->bank_tujuan }}</dd>
                @endif
            </dl>

            @if ($transaction->bukti_bayar_url)
                <div class="pt-3 border-t border-[#E2E8F0] space-y-2">
                    <span class="block text-[12px] font-semibold text-[#475569]">Bukti Pembayaran Pelanggan</span>
                    <a href="{{ $transaction->bukti_bayar_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-3 rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-2.5 hover:border-[#2563EB] transition-colors">
                        <img src="{{ $transaction->bukti_bayar_url }}" alt="Bukti Pembayaran" class="h-16 w-16 rounded-[10px] object-cover bg-white border border-[#E2E8F0]">
                        <span class="text-[12px] font-semibold text-[#2563EB]">Lihat ukuran penuh ↗</span>
                    </a>
                </div>
            @endif
        </section>
    </div>

    {{-- 4. Product Line Items Table --}}
    <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <h2 class="text-[16px] font-bold text-[#0F172A]">Daftar Produk Dibeli</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0]">
                        <th scope="col" class="pb-3 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Produk</th>
                        <th scope="col" class="pb-3 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Harga</th>
                        <th scope="col" class="pb-3 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Jumlah</th>
                        <th scope="col" class="pb-3 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @foreach ($transaction->details as $d)
                        <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                            <td class="py-3.5 pr-3 text-[14px] font-semibold text-[#0F172A]">
                                {{ $d->product->nama_produk ?? '-' }}
                                @if ($d->product && $d->product->trashed())
                                    <span class="ml-1.5 inline-flex rounded-full bg-[#F1F5F9] px-2 py-0.5 text-[10px] font-semibold text-[#64748B]">Produk Dihapus</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap py-3.5 px-3 text-right text-[13px] tabular-nums text-[#475569]">{{ $rp($d->harga_satuan) }}</td>
                            <td class="py-3.5 px-3 text-right text-[13px] tabular-nums text-[#475569]">{{ $d->qty }}</td>
                            <td class="whitespace-nowrap py-3.5 pl-3 text-right text-[14px] font-bold tabular-nums text-[#0F172A]">{{ $rp($d->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
