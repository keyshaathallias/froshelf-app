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
                Kelola transaksi langsung di toko dan pesanan WhatsApp (Ambil di Toko / GoSend).
            </p>
        </div>

        <a href="{{ route('transactions.create') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-[16px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors shrink-0 whitespace-nowrap shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
            <span>Catat Transaksi Baru</span>
        </a>
    </div>

    {{-- 2. 4-Column Order Status Summary Row --}}
    <section aria-label="Ringkasan status pesanan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-5 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Menunggu</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['menunggu'], 0, ',', '.') }}</span>
            </div>
            <span class="w-10 h-10 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#2563EB]" aria-hidden="true">schedule</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-5 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Diproses</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['diproses'], 0, ',', '.') }}</span>
            </div>
            <span class="w-10 h-10 rounded-[12px] bg-[#FEF3C7] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#D97706]" aria-hidden="true">autorenew</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-5 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Siap Diambil / GoSend</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['siap_diambil_dikirim'], 0, ',', '.') }}</span>
            </div>
            <span class="w-10 h-10 rounded-[12px] bg-[#EEF2FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#4F46E5]" aria-hidden="true">local_shipping</span>
            </span>
        </div>

        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-5 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Selesai Hari Ini</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">{{ number_format($statusCounts['selesai_hari_ini'], 0, ',', '.') }}</span>
            </div>
            <span class="w-10 h-10 rounded-[12px] bg-[#DCFCE7] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px] text-[#059669]" aria-hidden="true">check_circle</span>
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
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                    <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                    <option value="siap_diambil_dikirim" @selected(request('status') === 'siap_diambil_dikirim')>Siap / GoSend</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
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
                                'menunggu' => 'background-color:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE;',
                                'diproses' => 'background-color:#FEF3C7;color:#B45309;border-color:#FDE68A;',
                                'siap_diambil_dikirim' => 'background-color:#EEF2FF;color:#4338CA;border-color:#C7D2FE;',
                                default => 'background-color:#DCFCE7;color:#047857;border-color:#A7F3D0;',
                            };
                            $detailPayload = [
                                'code' => $trx->nomor_transaksi,
                                'time' => $trx->created_at ? $trx->created_at->format('H:i') . ' WIB' : $trx->tanggal->format('d/m/Y'),
                                'customer' => $customerName,
                                'channelLabel' => $channelBadge['label'],
                                'channelStyle' => $channelBadge['style'],
                                'priceType' => $trx->tipe_harga === 'reseller' ? 'Reseller' : 'Normal',
                                'payment' => $paymentLabel,
                                'total' => 'Rp ' . number_format($trx->total_harga, 0, ',', '.'),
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
                                <div class="inline-flex items-center gap-1.5 text-[14px] text-[#475569]">
                                    <span class="material-symbols-outlined text-[16px] text-[#64748B]" aria-hidden="true">{{ $paymentIcon }}</span>
                                    <span>{{ $paymentLabel }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle text-right whitespace-nowrap">
                                <span class="text-[14px] font-semibold text-[#0F172A] tabular-nums">
                                    Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                <form method="POST" action="{{ route('transactions.status.update', $trx) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status"
                                            onchange="this.form.submit()"
                                            aria-label="Status transaksi {{ $trx->nomor_transaksi }}"
                                            class="pl-3 pr-7 py-1.5 rounded-full border text-[12px] font-semibold focus:outline-none focus:ring-1 focus:ring-[#2563EB] transition-colors cursor-pointer"
                                            style="{{ $statusStyle }}">
                                        <option value="menunggu" @selected($trx->status === 'menunggu')>Menunggu</option>
                                        <option value="diproses" @selected($trx->status === 'diproses')>Diproses</option>
                                        <option value="siap_diambil_dikirim" @selected($trx->status === 'siap_diambil_dikirim')>Siap / GoSend</option>
                                        <option value="selesai" @selected($trx->status === 'selesai')>Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-4 pl-3 align-middle text-right whitespace-nowrap">
                                <button type="button"
                                        data-tx-detail='@json($detailPayload)'
                                        class="px-3 py-1.5 rounded-[6px] text-[12px] font-semibold text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                    Detail
                                </button>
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
        <div class="p-6 border-t border-[#E2E8F0] flex items-center gap-3">
            <a id="tx-detail-full-link" href="#"
               class="flex-1 py-3 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-center text-[14px] font-semibold transition-colors">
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
            const fullLinkEl = document.getElementById('tx-detail-full-link');
            const closeBtn = document.getElementById('tx-close-detail-btn');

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
                        <div class="flex flex-col gap-2">
                            <span class="text-[12px] font-semibold text-[#0F172A]">Daftar Produk</span>
                            <ul class="flex flex-col gap-2">${itemsHtml}</ul>
                        </div>
                        <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-[14px] font-semibold text-[#475569]">Total Tagihan</span>
                            <span class="text-[18px] font-bold text-[#0F172A] tabular-nums">${tx.total || 'Rp 0'}</span>
                        </div>
                    `;
                    drawer?.classList.remove('hidden');
                    drawer?.classList.add('flex');
                    backdrop?.classList.remove('hidden');
                });
            });

            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
        });
    </script>
@endsection
