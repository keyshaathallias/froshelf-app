@extends('layouts.app')

@section('title', 'Rekap Laporan')
@section('page_title', 'Rekap Laporan')

@section('content')
    @php
        $queryParams = request()->except(['page']);
        $activeReportTab = request('tab', 'transaksi');
        if (! in_array($activeReportTab, ['transaksi', 'produk', 'stok'], true)) {
            $activeReportTab = 'transaksi';
        }
    @endphp

    {{-- 1. Page Header Row --}}
    <div class="flex flex-col gap-1">
        <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
            Rekap Laporan &amp; Export
        </h1>
        <p class="text-[14px] leading-[20px] text-[#475569]">
            Ringkasan omzet harian/bulanan per metode pembayaran, kanal penjualan, dan kondisi stok.
        </p>
    </div>

    {{-- 2. Integrated Filter & Export Toolbar Card --}}
    <form method="GET" action="{{ route('reports.index') }}"
          class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0]">
                <span class="material-symbols-outlined text-[16px] text-[#64748B]" aria-hidden="true">calendar_today</span>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" aria-label="Tanggal dari"
                       class="bg-transparent border-0 p-0 text-[12px] font-semibold text-[#0F172A] focus:ring-0">
                <span class="text-[12px] text-[#64748B]">–</span>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" aria-label="Tanggal sampai"
                       class="bg-transparent border-0 p-0 text-[12px] font-semibold text-[#0F172A] focus:ring-0">
            </div>

            <select name="kanal" aria-label="Filter kanal penjualan"
                    class="px-3.5 py-2 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                <option value="">Semua Kanal</option>
                <option value="toko" @selected(request('kanal') === 'toko')>Toko (Kasir)</option>
                <option value="wa" @selected(request('kanal') === 'wa')>WhatsApp</option>
            </select>

            <select name="metode_bayar" aria-label="Filter metode pembayaran"
                    class="px-3.5 py-2 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                <option value="">Semua Metode</option>
                <option value="tunai" @selected(request('metode_bayar') === 'tunai')>Tunai</option>
                <option value="transfer" @selected(request('metode_bayar') === 'transfer')>Transfer</option>
                <option value="qris" @selected(request('metode_bayar') === 'qris')>QRIS</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 rounded-[12px] bg-[#EFF6FF] text-[#2563EB] hover:bg-[#DBEAFE] text-[12px] font-semibold transition-colors">
                Terapkan
            </button>

            @if (request()->hasAny(['tanggal_dari', 'tanggal_sampai', 'kanal', 'metode_bayar']))
                <a href="{{ route('reports.index') }}"
                   class="px-3 py-2 rounded-[12px] text-[12px] font-semibold text-[#475569] hover:bg-[#F1F5F9]">
                    Reset
                </a>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0 xl:border-l xl:border-[#E2E8F0] xl:pl-3">
            <a href="{{ route('reports.export.csv', $queryParams) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[12px] border border-[#E2E8F0] bg-white text-[#0F172A] hover:bg-[#F1F5F9] text-[12px] font-semibold transition-colors">
                <span class="material-symbols-outlined text-[16px] text-[#475569]" aria-hidden="true">table_view</span>
                <span>Export CSV</span>
            </a>

            <a href="{{ route('reports.export.pdf', $queryParams) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[12px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[12px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">picture_as_pdf</span>
                <span>Export PDF</span>
            </a>
        </div>
    </form>

    {{-- 3. 4-Column KPI Summary Row --}}
    <section aria-label="Ringkasan omzet dan metode pembayaran" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
        {{-- Card 1: Total Omzet --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Total Omzet</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#2563EB]" aria-hidden="true">receipt_long</span>
                </span>
            </div>
            <span class="text-[22px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569] tabular-nums">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }} transaksi tercatat
            </span>
        </div>

        {{-- Card 2: Tunai (Laci Kasir) --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Tunai (Laci Kasir)</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#DCFCE7] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#059669]" aria-hidden="true">payments</span>
                </span>
            </div>
            <span class="text-[22px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                Rp {{ number_format($tunaiTotal, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569]">
                Cocokkan dengan uang fisik
            </span>
        </div>

        {{-- Card 3: Transfer Bank --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Transfer Bank</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#E0F2FE] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#0284C7]" aria-hidden="true">account_balance</span>
                </span>
            </div>
            <span class="text-[22px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                Rp {{ number_format($transferTotal, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569] tabular-nums">
                {{ number_format($transferCount, 0, ',', '.') }} transaksi
            </span>
        </div>

        {{-- Card 4: QRIS --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">QRIS</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#EEF2FF] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#4F46E5]" aria-hidden="true">qr_code_2</span>
                </span>
            </div>
            <span class="text-[22px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                Rp {{ number_format($qrisTotal, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569] tabular-nums">
                {{ number_format($qrisCount, 0, ',', '.') }} transaksi
            </span>
        </div>
    </section>

    {{-- 4. Main Tabbed Report Card --}}
    <section aria-label="Detail rekap laporan" class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        {{-- Report Tabs --}}
        <div class="flex flex-wrap items-center gap-2 border-b border-[#E2E8F0] pb-4" role="tablist" aria-label="Jenis rekap laporan">
            <button type="button" data-report-tab="transaksi"
                    class="px-4 py-2 rounded-full text-[13px] font-semibold transition-colors {{ $activeReportTab === 'transaksi' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Rekap Transaksi
            </button>
            <button type="button" data-report-tab="produk"
                    class="px-4 py-2 rounded-full text-[13px] font-semibold transition-colors {{ $activeReportTab === 'produk' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Rekap per Produk
            </button>
            <button type="button" data-report-tab="stok"
                    class="px-4 py-2 rounded-full text-[13px] font-semibold transition-colors {{ $activeReportTab === 'stok' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Kondisi Stok &amp; Expired
            </button>
        </div>

        {{-- TAB 1: Rekap Transaksi --}}
        <div data-report-panel="transaksi" class="{{ $activeReportTab === 'transaksi' ? '' : 'hidden' }} space-y-5">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0]">
                            <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Tanggal &amp; Kode</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Kanal</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Pemesan</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Metode Bayar</th>
                            <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($transactions as $trx)
                            @php
                                $isWa = $trx->kanal === 'wa';
                                $metodeBadge = match ($trx->metode_bayar) {
                                    'tunai' => ['label' => 'Tunai', 'class' => 'bg-[#DCFCE7] text-[#047857]'],
                                    'transfer' => ['label' => 'Transfer', 'class' => 'bg-[#EEF2FF] text-[#4338CA]'],
                                    default => ['label' => 'QRIS', 'class' => 'bg-[#EFF6FF] text-[#2563EB]'],
                                };
                            @endphp
                            <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                                <td class="py-4 pr-3 align-middle whitespace-nowrap">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-mono text-[12px] font-semibold text-[#0F172A] tabular-nums">{{ $trx->nomor_transaksi }}</span>
                                        <span class="text-[12px] text-[#64748B] tabular-nums">
                                            {{ optional($trx->tanggal)->translatedFormat('d M Y') ?? '-' }}
                                            @if ($trx->created_at)
                                                · {{ $trx->created_at->format('H:i') }} WIB
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-3 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold {{ $isWa ? 'bg-[#E0F2FE] text-[#0369A1]' : 'bg-[#F1F5F9] text-[#475569]' }}">
                                        {{ $isWa ? 'WhatsApp' : 'Toko' }}
                                    </span>
                                </td>
                                <td class="py-4 px-3 align-middle text-[14px] font-medium text-[#0F172A]">
                                    {{ $trx->nama_pemesan ?? $trx->customer?->nama_pelanggan ?? 'Pelanggan Umum' }}
                                </td>
                                <td class="py-4 px-3 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] text-[12px] font-semibold {{ $metodeBadge['class'] }}">
                                        {{ $metodeBadge['label'] }}
                                    </span>
                                </td>
                                <td class="py-4 pl-3 align-middle text-right whitespace-nowrap">
                                    <span class="text-[14px] font-semibold text-[#0F172A] tabular-nums">
                                        Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-[13px] text-[#64748B]">
                                    Tidak ada transaksi pada periode atau filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Summary Bar --}}
            <div class="rounded-[14px] bg-[#F7F8FC] border border-[#E2E8F0] px-5 py-3.5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-0.5">
                    <span class="text-[13px] font-semibold text-[#0F172A]">
                        Total Periode Terpilih ({{ number_format($jumlahTransaksi, 0, ',', '.') }} Transaksi)
                    </span>
                    <span class="text-[12px] text-[#475569] tabular-nums">
                        Termasuk PPN (11%): <strong class="text-[#0F172A]">Rp {{ number_format($totalPajak ?? 0, 0, ',', '.') }}</strong>
                    </span>
                </div>
                <span class="text-[16px] font-bold text-[#2563EB] tabular-nums">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </span>
            </div>

            @if ($transactions->total() > 0)
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span class="text-[12px] text-[#475569] tabular-nums">
                        Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                    </span>
                    <div>
                        {{ $transactions->links() }}
                    </div>
                </div>
            @endif
        </div>

        {{-- TAB 2: Rekap per Produk --}}
        <div data-report-panel="produk" class="{{ $activeReportTab === 'produk' ? '' : 'hidden' }} space-y-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0]">
                            <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">SKU</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Nama Produk</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Qty Terjual</th>
                            <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($rekapProduk as $item)
                            <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                                <td class="py-3.5 pr-3 font-mono text-[12px] font-semibold text-[#0F172A]">{{ $item['kode_sku'] }}</td>
                                <td class="py-3.5 px-3 text-[14px] font-medium text-[#0F172A]">{{ $item['nama_produk'] }}</td>
                                <td class="py-3.5 px-3 text-right text-[14px] text-[#475569] tabular-nums">{{ number_format($item['qty_terjual'], 0, ',', '.') }} pack</td>
                                <td class="py-3.5 pl-3 text-right text-[14px] font-semibold text-[#0F172A] tabular-nums">Rp {{ number_format($item['total_omzet'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-[13px] text-[#64748B]">
                                    Belum ada penjualan produk pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB 3: Kondisi Stok & Expired --}}
        <div data-report-panel="stok" class="{{ $activeReportTab === 'stok' ? '' : 'hidden' }} space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-4">
                <button type="button"
                        data-stok-filter="aman"
                        class="stok-filter-card rounded-[14px] bg-[#F7F8FC] hover:bg-[#ECFDF5] border border-[#E2E8F0] hover:border-[#6EE7B7] p-4 flex items-center justify-between text-left transition-colors cursor-pointer">
                    <div>
                        <span class="block text-[13px] font-semibold text-[#475569]">Stok Aman</span>
                        <span class="block text-[11px] text-[#64748B] mt-0.5">Klik untuk filter</span>
                    </div>
                    <span class="text-[16px] font-bold text-[#059669] tabular-nums">{{ $rekapStok['aman'] }} SKU</span>
                </button>
                <button type="button"
                        data-stok-filter="menipis"
                        class="stok-filter-card rounded-[14px] bg-[#F7F8FC] hover:bg-[#FFFBEB] border border-[#E2E8F0] hover:border-[#FCD34D] p-4 flex items-center justify-between text-left transition-colors cursor-pointer">
                    <div>
                        <span class="block text-[13px] font-semibold text-[#475569]">Stok Menipis / Habis</span>
                        <span class="block text-[11px] text-[#64748B] mt-0.5">Klik untuk filter</span>
                    </div>
                    <span class="text-[16px] font-bold text-[#D97706] tabular-nums">{{ $rekapStok['menipis'] + $rekapStok['habis'] }} SKU</span>
                </button>
                <button type="button"
                        data-stok-filter="expired"
                        class="stok-filter-card rounded-[14px] bg-[#F7F8FC] hover:bg-[#FFF1F2] border border-[#E2E8F0] hover:border-[#FDA4AF] p-4 flex items-center justify-between text-left transition-colors cursor-pointer">
                    <div>
                        <span class="block text-[13px] font-semibold text-[#475569]">Expired / Segera (&le; 7 Hari)</span>
                        <span class="block text-[11px] text-[#64748B] mt-0.5">Klik untuk filter</span>
                    </div>
                    <span class="text-[16px] font-bold text-[#E11D48] tabular-nums">{{ $rekapExpired['expired'] + $rekapExpired['segera_expired'] }} SKU</span>
                </button>
            </div>

            <div id="stok-filter-banner" class="hidden flex-wrap items-center justify-between gap-2 rounded-xl bg-[#EFF6FF] px-4 py-2.5 text-[13px] font-medium text-[#1E3A8A]">
                <span id="stok-filter-banner-text"></span>
                <button type="button" id="reset-stok-filter-btn" class="font-bold text-[#2563EB] underline">
                    Tampilkan Semua
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0]">
                            <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Produk &amp; SKU</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Lokasi</th>
                            <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Stok / Min</th>
                            <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Tanggal Expired</th>
                        </tr>
                    </thead>
                    <tbody id="report-stok-tbody" class="divide-y divide-[#F1F5F9]">
                        @php
                            $expLimit7 = now()->copy()->addDays(7)->endOfDay();
                        @endphp
                        @forelse ($products as $prod)
                            @php
                                $isLowStock = $prod->stok_saat_ini <= $prod->stok_minimum;
                                $isExpSoon = $prod->tanggal_expired !== null && $prod->tanggal_expired->lte($expLimit7);
                            @endphp
                            <tr data-stok-row
                                data-is-aman="{{ $isLowStock ? '0' : '1' }}"
                                data-is-menipis="{{ $isLowStock ? '1' : '0' }}"
                                data-is-expired="{{ $isExpSoon ? '1' : '0' }}"
                                class="hover:bg-[#F7F8FC]/70 transition-colors">
                                <td class="py-3.5 pr-3">
                                    <a href="{{ route('products.show', $prod) }}" class="block text-[14px] font-semibold text-[#0F172A] hover:text-[#2563EB] transition-colors">
                                        {{ $prod->nama_produk }}
                                    </a>
                                    <span class="font-mono text-[12px] text-[#64748B]">{{ $prod->kode_sku }}</span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold">
                                        {{ $prod->lokasi_penyimpanan }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right text-[13px] font-semibold tabular-nums {{ $isLowStock ? 'text-[#D97706]' : 'text-[#0F172A]' }}">
                                    {{ $prod->stok_saat_ini }} / {{ $prod->stok_minimum }} pack
                                </td>
                                <td class="py-3.5 pl-3 text-[13px] tabular-nums {{ $isExpSoon ? 'font-semibold text-[#E11D48]' : 'text-[#475569]' }}">
                                    {{ optional($prod->tanggal_expired)->translatedFormat('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-[13px] text-[#64748B]">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="report-stok-empty-filter" class="hidden">
                            <td colspan="4" class="py-10 text-center text-[13px] text-[#64748B]">
                                Tidak ada produk pada kategori status ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('[data-report-tab]');
            const panels = document.querySelectorAll('[data-report-panel]');

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.getAttribute('data-report-tab');
                    tabs.forEach((t) => {
                        const active = t.getAttribute('data-report-tab') === target;
                        t.classList.toggle('bg-[#EFF6FF]', active);
                        t.classList.toggle('text-[#2563EB]', active);
                        t.classList.toggle('text-[#475569]', !active);
                        t.classList.toggle('hover:bg-[#F1F5F9]', !active);
                    });
                    panels.forEach((p) => {
                        p.classList.toggle('hidden', p.getAttribute('data-report-panel') !== target);
                    });
                });
            });

            // Filter interaktif untuk 3 kartu Kondisi Stok & Expired
            const filterCards = document.querySelectorAll('.stok-filter-card');
            const stokRows = document.querySelectorAll('[data-stok-row]');
            const emptyFilterRow = document.getElementById('report-stok-empty-filter');
            const banner = document.getElementById('stok-filter-banner');
            const bannerText = document.getElementById('stok-filter-banner-text');
            const resetBtn = document.getElementById('reset-stok-filter-btn');
            let activeStokFilter = null;

            const labels = {
                aman: 'Menampilkan produk dengan status Stok Aman',
                menipis: 'Menampilkan produk dengan status Stok Menipis / Habis',
                expired: 'Menampilkan produk dengan status Expired / Segera (≤ 7 Hari)',
            };

            const applyStokFilter = (filterKey) => {
                activeStokFilter = activeStokFilter === filterKey ? null : filterKey;

                filterCards.forEach((card) => {
                    const key = card.getAttribute('data-stok-filter');
                    const isActive = key === activeStokFilter;
                    card.classList.toggle('ring-2', isActive);
                    card.classList.toggle('ring-[#2563EB]', isActive);
                    card.classList.toggle('bg-[#EFF6FF]', isActive);
                    card.classList.toggle('bg-[#F7F8FC]', !isActive);
                });

                let visibleCount = 0;
                stokRows.forEach((row) => {
                    let show = true;
                    if (activeStokFilter === 'aman') show = row.getAttribute('data-is-aman') === '1';
                    if (activeStokFilter === 'menipis') show = row.getAttribute('data-is-menipis') === '1';
                    if (activeStokFilter === 'expired') show = row.getAttribute('data-is-expired') === '1';
                    row.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (emptyFilterRow) {
                    emptyFilterRow.classList.toggle('hidden', !(activeStokFilter && visibleCount === 0));
                }

                if (banner && bannerText) {
                    if (activeStokFilter) {
                        bannerText.textContent = `${labels[activeStokFilter]} (${visibleCount} SKU)`;
                        banner.classList.remove('hidden');
                        banner.classList.add('flex');
                    } else {
                        banner.classList.add('hidden');
                        banner.classList.remove('flex');
                    }
                }
            };

            filterCards.forEach((card) => {
                card.addEventListener('click', () => applyStokFilter(card.getAttribute('data-stok-filter')));
            });
            resetBtn?.addEventListener('click', () => applyStokFilter(null));
        });
    </script>
@endsection
