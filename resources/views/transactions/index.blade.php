@extends('layouts.app')

@section('title', 'Kasir & Transaksi')
@section('page_title', 'Kasir & Transaksi')

@section('content')
    {{-- 1. Page Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Daftar Transaksi &amp; Pesanan
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Kelola transaksi langsung di toko dan pesanan masuk dari Katalog Online (Ambil di Toko / GoSend).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button"
                    id="open-pickup-scan-btn"
                    class="inline-flex items-center gap-2 px-4 py-3 rounded-[16px] bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-[#EFF6FF] hover:border-[#2563EB] hover:text-[#2563EB] text-[14px] font-semibold transition-colors whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_scanner</span>
                <span>Scan QR Pick-Up</span>
            </button>

            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-[16px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors whitespace-nowrap shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                <span>Catat Transaksi Toko</span>
            </a>
        </div>
    </div>

    {{-- 2. 4-Column Order Status Summary Row (Selesai & Dibatalkan dipisah) --}}
    <section aria-label="Ringkasan status pesanan" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 sm:p-5 flex items-center justify-between gap-2.5 sm:gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[11px] sm:text-[12px] font-semibold text-[#475569] truncate">Menunggu Konfirmasi</span>
                <span class="text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['menunggu'], 0, ',', '.') }}</span>
            </div>
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#2563EB]" aria-hidden="true">schedule</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 sm:p-5 flex items-center justify-between gap-2.5 sm:gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[11px] sm:text-[12px] font-semibold text-[#475569] truncate">Siap Diambil / GoSend</span>
                <span class="text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['siap_diambil_dikirim'], 0, ',', '.') }}</span>
            </div>
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-[12px] bg-[#EEF2FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#4F46E5]" aria-hidden="true">local_shipping</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 sm:p-5 flex items-center justify-between gap-2.5 sm:gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[11px] sm:text-[12px] font-semibold text-[#475569] truncate">Selesai Hari Ini</span>
                <span class="text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['selesai_hari_ini'], 0, ',', '.') }}</span>
            </div>
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-[12px] bg-[#DCFCE7] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#059669]" aria-hidden="true">check_circle</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 sm:p-5 flex items-center justify-between gap-2.5 sm:gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[11px] sm:text-[12px] font-semibold text-[#475569] truncate">Dibatalkan</span>
                <span class="text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['dibatalkan'], 0, ',', '.') }}</span>
            </div>
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-[12px] bg-[#FFE4E6] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]" aria-hidden="true">cancel</span>
            </span>
        </div>
    </section>

    {{-- 3. Main Transactions Table Card --}}
    <section aria-label="Tabel daftar transaksi" class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        {{-- Integrated Airy Filter Toolbar --}}
        <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kode transaksi atau nama pemesan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[14px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition-colors">
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <select name="kanal" aria-label="Filter kanal" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Kanal: Semua</option>
                    <option value="toko" @selected(request('kanal') === 'toko')>Kanal: Toko</option>
                    <option value="web" @selected(request('kanal') === 'web')>Kanal: Katalog Online</option>
                    <option value="wa" @selected(request('kanal') === 'wa')>Kanal: WhatsApp</option>
                </select>

                <select name="metode_bayar" aria-label="Filter pembayaran" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Pembayaran: Semua</option>
                    <option value="tunai" @selected(request('metode_bayar') === 'tunai')>Tunai</option>
                    <option value="transfer" @selected(request('metode_bayar') === 'transfer')>Transfer</option>
                    <option value="qris" @selected(request('metode_bayar') === 'qris')>QRIS</option>
                </select>

                <select name="status" aria-label="Filter status" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Status: Semua</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Konfirmasi</option>
                    <option value="siap_diambil_dikirim" @selected(request('status') === 'siap_diambil_dikirim')>Siap / GoSend</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>

                <select name="sort" aria-label="Urutkan transaksi" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="newest" @selected(request('sort', 'newest') === 'newest')>Urutkan: Terbaru</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Urutkan: Terlama</option>
                    <option value="highest" @selected(request('sort') === 'highest')>Total Tertinggi</option>
                </select>

                @if (request()->hasAny(['search', 'kanal', 'metode_bayar', 'status', 'sort']))
                    <a href="{{ route('transactions.index') }}"
                       class="px-3 py-2.5 rounded-[12px] border border-[#E2E8F0] bg-white text-[12px] font-semibold text-[#475569] hover:bg-[#F1F5F9]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Spacious SaaS Data Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0]">
                        <th scope="col" class="pb-3.5 pr-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider">Kode &amp; Waktu</th>
                        <th scope="col" class="pb-3.5 px-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider">Pemesan &amp; Kanal</th>
                        <th scope="col" class="pb-3.5 px-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider">Tipe Harga</th>
                        <th scope="col" class="pb-3.5 px-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider">Metode Bayar</th>
                        <th scope="col" class="pb-3.5 px-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Total</th>
                        <th scope="col" class="pb-3.5 px-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider">Status</th>
                        <th scope="col" class="pb-3.5 pl-3 text-[12px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($transactions as $trx)
                        @php
                            $customerName = $trx->nama_pemesan ?? $trx->customer?->nama_pelanggan ?? 'Pelanggan Umum';
                            $channelBadge = match (true) {
                                $trx->kanal === 'toko' => ['label' => 'Toko', 'style' => 'background-color:#F1F5F9;color:#475569;'],
                                $trx->kanal === 'web' && $trx->metode_pengiriman === 'gosend' => ['label' => 'Katalog · GoSend', 'style' => 'background-color:#EEF2FF;color:#4338CA;'],
                                $trx->kanal === 'web' => ['label' => 'Katalog · Ambil di Toko', 'style' => 'background-color:#E0F2FE;color:#0369A1;'],
                                $trx->metode_pengiriman === 'gosend' => ['label' => 'WA · GoSend', 'style' => 'background-color:#EEF2FF;color:#4338CA;'],
                                default => ['label' => 'WA · Ambil di Toko', 'style' => 'background-color:#E0F2FE;color:#0369A1;'],
                            };
                            $paymentIcon = match ($trx->metode_bayar) {
                                'tunai' => 'payments',
                                'transfer' => 'account_balance',
                                default => 'qr_code_2',
                            };
                            $paymentLabel = match ($trx->metode_bayar) {
                                'tunai' => 'Tunai',
                                'transfer' => 'Transfer',
                                'qris' => 'QRIS',
                                default => strtoupper((string) $trx->metode_bayar),
                            };
                            $statusStyle = match ($trx->status) {
                                'menunggu' => 'background-color:#EFF6FF;color:#1D4ED8;',
                                'siap_diambil_dikirim' => 'background-color:#EEF2FF;color:#4338CA;',
                                'dibatalkan' => 'background-color:#FFE4E6;color:#93000A;',
                                default => 'background-color:#DCFCE7;color:#047857;',
                            };
                            $detailPayload = [
                                'code' => $trx->nomor_transaksi,
                                'time' => $trx->created_at ? $trx->created_at->format('H:i') . ' WIB' : $trx->tanggal->format('d/m/Y'),
                                'customer' => $customerName,
                                'channelLabel' => $channelBadge['label'],
                                'channelStyle' => $channelBadge['style'],
                                'priceType' => $trx->tipe_harga === 'reseller' ? 'Reseller' : 'Normal',
                                'payment' => $paymentLabel . ($trx->bank_tujuan ? ' (' . $trx->bank_tujuan . ')' : ''),
                                'total' => 'Rp ' . number_format($trx->total_harga, 0, ',', '.'),
                                'status' => $trx->status,
                                'isNonCash' => in_array($trx->metode_bayar, ['qris', 'transfer'], true),
                                'statusUrl' => route('transactions.status.update', $trx),
                                'proofUrl' => $trx->bukti_bayar_url,
                                'showUrl' => route('transactions.show', $trx),
                                'items' => $trx->details->map(fn ($d) => ($d->product?->nama_produk ?? 'Produk') . ' (' . $d->qty . 'x)')->values()->all(),
                            ];
                        @endphp
                        <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                            <td class="py-4 pr-3 align-middle whitespace-nowrap">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-mono text-[12px] font-semibold text-[#0F172A] tabular-nums">{{ $trx->nomor_transaksi }}</span>
                                    <span class="text-[12px] text-[#64748B] tabular-nums">
                                        {{ $trx->created_at ? $trx->created_at->format('H:i') . ' WIB' : $trx->tanggal->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[14px] font-semibold text-[#0F172A]">{{ $customerName }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[12px] font-semibold whitespace-nowrap" style="{{ $channelBadge['style'] }}">
                                        {{ $channelBadge['label'] }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-[6px] text-[12px] font-semibold {{ $trx->tipe_harga === 'reseller' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'bg-[#F1F5F9] text-[#475569]' }}">
                                    {{ $trx->tipe_harga === 'reseller' ? 'Reseller' : 'Normal' }}
                                </span>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <div class="inline-flex items-center gap-1.5 text-[14px] text-[#475569]">
                                        <span class="material-symbols-outlined text-[16px] text-[#64748B]" aria-hidden="true">{{ $paymentIcon }}</span>
                                        <span>{{ $paymentLabel }}</span>
                                    </div>
                                    @if ($trx->bukti_bayar_url)
                                        <button type="button"
                                                data-tx-detail='@json($detailPayload)'
                                                class="px-2 py-0.5 rounded-full bg-[#DCFCE7] text-[#047857] hover:bg-[#BBF7D0] text-[11px] font-semibold transition-colors">
                                            Cek Bukti
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle text-right whitespace-nowrap">
                                <span class="text-[14px] font-semibold text-[#0F172A] tabular-nums">
                                    Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                @if ($trx->isCancelled())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[12px] font-semibold" style="{{ $statusStyle }}">
                                        Dibatalkan
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('transactions.status.update', $trx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                                onchange="this.form.submit()"
                                                aria-label="Status transaksi {{ $trx->nomor_transaksi }}"
                                                class="pl-3 pr-7 py-1.5 rounded-full border-0 text-[12px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2563EB]/30 transition-colors cursor-pointer"
                                                style="{{ $statusStyle }}">
                                            <option value="menunggu" @selected($trx->status === 'menunggu')>Menunggu Konfirmasi</option>
                                            <option value="siap_diambil_dikirim" @selected($trx->status === 'siap_diambil_dikirim')>Siap / GoSend</option>
                                            <option value="selesai" @selected($trx->status === 'selesai')>Selesai</option>
                                            <option value="dibatalkan">Dibatalkan</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="py-4 pl-3 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if ($trx->status === 'menunggu')
                                        <button type="button"
                                                data-tx-detail='@json($detailPayload)'
                                                class="px-3 py-1.5 rounded-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[12px] font-semibold transition-colors">
                                            {{ $trx->bukti_bayar_url ? 'Cek & Konfirmasi' : 'Konfirmasi' }}
                                        </button>
                                    @elseif ($trx->status === 'siap_diambil_dikirim')
                                        <form method="POST" action="{{ route('transactions.status.update', $trx) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-full bg-[#DCFCE7] hover:bg-[#BBF7D0] text-[#047857] text-[12px] font-semibold transition-colors">
                                                Selesai
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button"
                                            data-tx-detail='@json($detailPayload)'
                                            class="px-3 py-1.5 rounded-[6px] text-[12px] font-semibold text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        Detail
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-[#64748B]" aria-hidden="true">receipt_long</span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">Tidak ada transaksi yang cocok</span>
                                    <span class="text-[13px] text-[#475569]">Ubah kata kunci pencarian atau filter untuk melihat transaksi lainnya.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Clean Pagination Footer --}}
        @if ($transactions->total() > 0)
            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <span class="text-[12px] text-[#475569] tabular-nums">
                    Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                </span>
                <div>
                    {{ $transactions->links() }}
                </div>
            </div>
        @endif
    </section>

    {{-- Slide-Over Detail Drawer --}}
    <div id="tx-detail-backdrop" class="fixed inset-0 z-50 bg-[#0F172A]/40 hidden" aria-hidden="true"></div>
    <aside id="tx-detail-drawer" role="dialog" aria-modal="true" aria-labelledby="tx-detail-title"
           class="fixed inset-y-0 right-0 z-50 w-full max-w-md bg-white border-l border-[#E2E8F0] shadow-xl hidden flex-col justify-between">
        <div class="flex flex-col overflow-y-auto">
            <div class="h-[68px] px-6 border-b border-[#E2E8F0] flex items-center justify-between gap-3 shrink-0">
                <div class="flex flex-col">
                    <h2 id="tx-detail-title" class="text-[18px] font-bold text-[#0F172A]">Detail Transaksi</h2>
                    <span id="tx-detail-code" class="font-mono text-[12px] text-[#475569]">-</span>
                </div>
                <button id="tx-close-detail-btn" type="button" aria-label="Tutup detail"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
            <div id="tx-detail-body" class="p-6 flex flex-col gap-5"></div>
        </div>
        <div class="p-6 border-t border-[#E2E8F0] flex flex-col gap-2.5">
            <div id="tx-drawer-actions" class="hidden flex-col gap-2"></div>
            <a id="tx-detail-full-link" href="#"
               class="w-full py-3 rounded-full bg-[#F1F5F9] text-[#0F172A] hover:bg-[#E2E8F0] text-center text-[13px] font-semibold transition-colors">
                Lihat Halaman Lengkap →
            </a>
        </div>
    </aside>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const drawer = document.getElementById('tx-detail-drawer');
            const backdrop = document.getElementById('tx-detail-backdrop');
            const codeEl = document.getElementById('tx-detail-code');
            const bodyEl = document.getElementById('tx-detail-body');
            const actionsEl = document.getElementById('tx-drawer-actions');
            const fullLinkEl = document.getElementById('tx-detail-full-link');
            const closeBtn = document.getElementById('tx-close-detail-btn');
            const csrfToken = @json(csrf_token());

            const closeDrawer = () => {
                drawer?.classList.add('hidden');
                drawer?.classList.remove('flex');
                backdrop?.classList.add('hidden');
            };

            document.querySelectorAll('[data-tx-detail]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const tx = JSON.parse(btn.getAttribute('data-tx-detail') || '{}');
                    codeEl.textContent = (tx.code || '') + (tx.time ? ' · ' + tx.time : '');
                    fullLinkEl.href = tx.showUrl || '#';
                    const itemsHtml = (tx.items || []).length
                        ? tx.items.map((item) => `<li class="px-3.5 py-2.5 rounded-[12px] bg-[#F1F5F9] text-[13px] text-[#0F172A]">${item}</li>`).join('')
                        : '<li class="px-3.5 py-2.5 rounded-[12px] bg-[#F1F5F9] text-[13px] text-[#64748B]">Tidak ada rincian item.</li>';

                    const proofHtml = tx.proofUrl
                        ? `<div class="flex flex-col gap-2">
                                <span class="text-[12px] font-semibold text-[#0F172A]">Bukti Pembayaran Pelanggan</span>
                                <a href="${tx.proofUrl}" target="_blank" rel="noopener" class="block rounded-[14px] bg-[#F7F8FC] p-2.5 hover:bg-[#EFF6FF] transition-colors">
                                    <img src="${tx.proofUrl}" alt="Bukti Pembayaran" class="w-full max-h-56 rounded-[10px] object-contain bg-white">
                                </a>
                           </div>`
                        : (tx.isNonCash && tx.status === 'menunggu'
                            ? `<div class="rounded-[12px] bg-[#FEF3C7] px-3.5 py-2.5 text-[12px] font-medium text-[#92400E]">
                                    Pelanggan belum mengunggah bukti pembayaran.
                               </div>`
                            : '');

                    bodyEl.innerHTML = `
                        <div class="p-4 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[12px] text-[#475569]">Pemesan</span>
                                <span class="text-[14px] font-semibold text-[#0F172A]">${tx.customer || '-'}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[12px] text-[#475569]">Kanal</span>
                                <span class="px-2.5 py-1 rounded-full text-[12px] font-semibold" style="${tx.channelStyle || ''}">${tx.channelLabel || '-'}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[12px] text-[#475569]">Tipe Harga</span>
                                <span class="text-[12px] font-semibold text-[#0F172A]">${tx.priceType || '-'}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[12px] text-[#475569]">Metode Bayar</span>
                                <span class="text-[12px] font-semibold text-[#0F172A]">${tx.payment || '-'}</span>
                            </div>
                        </div>
                        ${proofHtml}
                        <div class="flex flex-col gap-2">
                            <span class="text-[12px] font-semibold text-[#0F172A]">Daftar Produk</span>
                            <ul class="flex flex-col gap-2">${itemsHtml}</ul>
                        </div>
                        <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-[14px] font-semibold text-[#475569]">Total Tagihan</span>
                            <span class="text-[18px] font-bold text-[#0F172A] tabular-nums">${tx.total || 'Rp 0'}</span>
                        </div>
                    `;

                    if (actionsEl && tx.statusUrl) {
                        if (tx.status === 'menunggu') {
                            actionsEl.innerHTML = `
                                <div class="grid grid-cols-2 gap-2.5">
                                    <form method="POST" action="${tx.statusUrl}">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <input type="hidden" name="_method" value="PATCH">
                                        <input type="hidden" name="status" value="siap_diambil_dikirim">
                                        <button type="submit" class="w-full py-3 rounded-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors">
                                            Konfirmasi &amp; Siapkan
                                        </button>
                                    </form>
                                    <form method="POST" action="${tx.statusUrl}">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <input type="hidden" name="_method" value="PATCH">
                                        <input type="hidden" name="status" value="dibatalkan">
                                        <button type="submit" class="w-full py-3 rounded-full bg-[#FFDAD6] hover:bg-[#FFB4AB] text-[#93000A] text-[13px] font-semibold transition-colors">
                                            Tolak &amp; Batalkan
                                        </button>
                                    </form>
                                </div>
                            `;
                            actionsEl.classList.remove('hidden');
                            actionsEl.classList.add('flex');
                        } else if (tx.status === 'siap_diambil_dikirim') {
                            actionsEl.innerHTML = `
                                <form method="POST" action="${tx.statusUrl}">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="PATCH">
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="w-full py-3 rounded-full bg-[#DCFCE7] hover:bg-[#BBF7D0] text-[#047857] text-[13px] font-semibold transition-colors">
                                        Tandai Selesai
                                    </button>
                                </form>
                            `;
                            actionsEl.classList.remove('hidden');
                            actionsEl.classList.add('flex');
                        } else {
                            actionsEl.innerHTML = '';
                            actionsEl.classList.add('hidden');
                            actionsEl.classList.remove('flex');
                        }
                    }

                    drawer?.classList.remove('hidden');
                    drawer?.classList.add('flex');
                    backdrop?.classList.remove('hidden');
                });
            });

            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);

            // Modal Scan QR / Verifikasi Pick-Up
            const pickupBackdrop = document.getElementById('pickup-scan-backdrop');
            const pickupModal = document.getElementById('pickup-scan-modal');
            const openPickupBtn = document.getElementById('open-pickup-scan-btn');
            const closePickupBtn = document.getElementById('close-pickup-scan-btn');
            const cancelPickupBtn = document.getElementById('cancel-pickup-scan-btn');
            const startCameraBtn = document.getElementById('start-qr-camera-btn');
            const stopCameraBtn = document.getElementById('stop-qr-camera-btn');
            const qrReaderBox = document.getElementById('qr-reader-wrapper');
            const qrStatusEl = document.getElementById('qr-camera-status');
            const pickupInput = document.getElementById('pickup-code-input');
            const pickupForm = document.getElementById('pickup-verify-form');

            let html5QrScanner = null;
            let scannerRunning = false;

            const stopQrCamera = async () => {
                if (html5QrScanner && scannerRunning) {
                    try {
                        await html5QrScanner.stop();
                        await html5QrScanner.clear();
                    } catch (_) {}
                }
                scannerRunning = false;
                qrReaderBox?.classList.add('hidden');
                startCameraBtn?.classList.remove('hidden');
                stopCameraBtn?.classList.add('hidden');
            };

            const loadQrLib = () => new Promise((resolve, reject) => {
                if (window.Html5Qrcode) return resolve(window.Html5Qrcode);
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                script.onload = () => resolve(window.Html5Qrcode);
                script.onerror = () => reject(new Error('Gagal memuat library kamera QR.'));
                document.head.appendChild(script);
            });

            const openPickupModal = () => {
                pickupBackdrop?.classList.remove('hidden');
                pickupModal?.classList.remove('hidden');
                pickupModal?.classList.add('flex');
                if (qrStatusEl) qrStatusEl.textContent = '';
                setTimeout(() => pickupInput?.focus(), 60);
            };

            const closePickupModal = async () => {
                await stopQrCamera();
                pickupModal?.classList.add('hidden');
                pickupModal?.classList.remove('flex');
                pickupBackdrop?.classList.add('hidden');
            };

            openPickupBtn?.addEventListener('click', openPickupModal);
            closePickupBtn?.addEventListener('click', closePickupModal);
            cancelPickupBtn?.addEventListener('click', closePickupModal);
            pickupBackdrop?.addEventListener('click', closePickupModal);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && pickupModal && !pickupModal.classList.contains('hidden')) {
                    closePickupModal();
                }
            });

            startCameraBtn?.addEventListener('click', async () => {
                if (qrStatusEl) qrStatusEl.textContent = 'Menyiapkan kamera...';
                try {
                    const Html5Qrcode = await loadQrLib();
                    qrReaderBox?.classList.remove('hidden');
                    startCameraBtn?.classList.add('hidden');
                    stopCameraBtn?.classList.remove('hidden');

                    html5QrScanner = new Html5Qrcode('qr-reader');
                    await html5QrScanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        async (decodedText) => {
                            const cleaned = decodedText.trim().toUpperCase();
                            if (pickupInput) pickupInput.value = cleaned;
                            if (qrStatusEl) qrStatusEl.textContent = `QR terbaca: ${cleaned}. Memverifikasi...`;
                            await stopQrCamera();
                            pickupForm?.submit();
                        },
                        () => {}
                    );
                    scannerRunning = true;
                    if (qrStatusEl) qrStatusEl.textContent = 'Arahkan kamera ke QR Pick-Up pada HP pelanggan.';
                } catch (err) {
                    await stopQrCamera();
                    if (qrStatusEl) {
                        qrStatusEl.textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera atau ketik kode Pick-Up secara manual di bawah.';
                    }
                }
            });

            stopCameraBtn?.addEventListener('click', async () => {
                await stopQrCamera();
                if (qrStatusEl) qrStatusEl.textContent = 'Kamera dihentikan.';
            });
        });
    </script>

    {{-- Modal Scan QR / Verifikasi Pick-Up --}}
    <div id="pickup-scan-backdrop" class="fixed inset-0 z-50 bg-[#0F172A]/40 backdrop-blur-[2px] hidden" aria-hidden="true"></div>
    <div id="pickup-scan-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="pickup-scan-title"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 pointer-events-none">
        <div class="w-full max-w-md rounded-[20px] bg-white border border-[#E2E8F0] shadow-[0_20px_50px_-12px_rgba(15,23,42,0.22)] overflow-hidden pointer-events-auto">
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 rounded-[12px] bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">qr_code_scanner</span>
                    </span>
                    <div class="min-w-0">
                        <h2 id="pickup-scan-title" class="text-[16px] font-bold text-[#0F172A] truncate">Scan QR Pick-Up</h2>
                        <p class="text-[12px] text-[#475569] truncate">Pindai QR pelanggan untuk menandai pesanan Selesai.</p>
                    </div>
                </div>
                <button type="button"
                        id="close-pickup-scan-btn"
                        aria-label="Tutup modal scan QR"
                        class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="p-6 flex flex-col gap-4">
                {{-- Kamera QR Scanner --}}
                <div class="rounded-[16px] bg-[#F7F8FC] p-4 flex flex-col items-center gap-3">
                    <div id="qr-reader-wrapper" class="hidden w-full overflow-hidden rounded-[12px] bg-[#0F172A]">
                        <div id="qr-reader" class="w-full"></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <button type="button"
                                id="start-qr-camera-btn"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_camera</span>
                            <span>Aktifkan Kamera Scan QR</span>
                        </button>
                        <button type="button"
                                id="stop-qr-camera-btn"
                                class="hidden inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FFDAD6] hover:bg-[#FFB4AB] text-[#93000A] text-[13px] font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">videocam_off</span>
                            <span>Hentikan Kamera</span>
                        </button>
                    </div>
                    <p id="qr-camera-status" class="text-[12px] text-[#475569] text-center empty:hidden"></p>
                </div>

                <div class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                    <span class="h-px flex-1 bg-[#E2E8F0]"></span>
                    <span>Atau masukkan kode manual / scanner USB</span>
                    <span class="h-px flex-1 bg-[#E2E8F0]"></span>
                </div>

                {{-- Form Verifikasi Kode Pick-Up --}}
                <form id="pickup-verify-form" method="POST" action="{{ route('transactions.verify_pickup') }}" class="flex flex-col gap-3">
                    @csrf
                    <div>
                        <label for="pickup-code-input" class="block text-[12px] font-semibold text-[#0F172A] mb-1.5">
                            Kode Pick-Up / Nomor Transaksi
                        </label>
                        <input id="pickup-code-input"
                               type="text"
                               name="pickup_code"
                               value="{{ old('pickup_code') }}"
                               required
                               autocomplete="off"
                               placeholder="Contoh: FS-8472 atau FS-20261223-0001"
                               class="w-full px-4 py-3 rounded-[12px] bg-[#F7F8FC] border border-[#CBD5E1] font-mono text-[14px] font-semibold uppercase tracking-wider text-[#0F172A] placeholder:font-sans placeholder:font-normal placeholder:normal-case placeholder:tracking-normal placeholder:text-[#64748B] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-1">
                        <button type="button"
                                id="cancel-pickup-scan-btn"
                                class="px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold inline-flex items-center gap-1.5 transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.28)]">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                            <span>Verifikasi &amp; Selesai</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
