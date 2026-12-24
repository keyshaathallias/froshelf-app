@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    @php
        $avgDaily = (int) round($dailyRevenue->avg('total'));
        $yMax = max(100000, $maxDailyRevenue);
        $formatShortRp = function (int $val): string {
            if ($val >= 1000000) {
                return 'Rp ' . rtrim(rtrim(number_format($val / 1000000, 2, ',', '.'), '0'), ',') . ' jt';
            }
            if ($val >= 1000) {
                return 'Rp ' . number_format((int) round($val / 1000), 0, ',', '.') . ' rb';
            }

            return 'Rp ' . number_format($val, 0, ',', '.');
        };
        $donutColors = ['#2563EB', '#38BDF8', '#818CF8', '#BAE6FD', '#93C5FD'];
        $circumference = 289.03;
    @endphp

    {{-- 1. Greeting & Action Row --}}
    <div class="flex flex-col gap-4">
        {{-- Top Row: Greeting + Single Primary CTA --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col gap-1 min-w-0">
                <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    Ringkasan penjualan toko &amp; Katalog Online serta kondisi stok freezer · <span class="font-semibold text-[#0F172A]">{{ $rangeLabel }}</span>.
                </p>
            </div>

            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[14px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)] shrink-0 whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                <span>Catat Transaksi</span>
            </a>
        </div>

        {{-- Second Row: Dedicated Period & Date-Range Filter Bar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 rounded-[16px] bg-white border border-[#E2E8F0] px-3.5 py-2.5 shadow-[0_2px_12px_-2px_rgba(30,58,138,0.04)]">
            <div role="group" aria-label="Filter periode" class="inline-flex items-center gap-1">
                @foreach ([
                    'hari_ini' => 'Hari Ini',
                    '7_hari' => '7 Hari',
                    'bulan_ini' => 'Bulan Ini',
                ] as $key => $label)
                    <a href="{{ route('dashboard', ['periode' => $key]) }}"
                       class="px-3.5 py-1.5 rounded-[10px] text-[12px] font-semibold transition-colors {{ $period === $key ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
                <div class="inline-flex items-center gap-1.5 rounded-[10px] bg-[#F7F8FC] border border-[#E2E8F0] px-2.5 py-1">
                    <span class="material-symbols-outlined text-[15px] text-[#64748B]" aria-hidden="true">calendar_today</span>
                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ $tanggalMulai ?? '' }}"
                           aria-label="Tanggal mulai"
                           class="border-0 bg-transparent text-[12px] font-medium text-[#0F172A] focus:outline-none focus:ring-0 py-0.5 px-0.5">
                    <span class="text-[11px] text-[#94A3B8]">—</span>
                    <input type="date"
                           name="tanggal_akhir"
                           value="{{ $tanggalAkhir ?? '' }}"
                           aria-label="Tanggal akhir"
                           class="border-0 bg-transparent text-[12px] font-medium text-[#0F172A] focus:outline-none focus:ring-0 py-0.5 px-0.5">
                </div>
                <button type="submit"
                        class="px-3.5 py-1.5 rounded-[10px] bg-[#EFF6FF] hover:bg-[#DBEAFE] text-[#2563EB] text-[12px] font-semibold transition-colors">
                    Terapkan
                </button>
                @if ($period === 'kustom')
                    <a href="{{ route('dashboard') }}"
                       class="px-2.5 py-1.5 rounded-[10px] text-[12px] font-semibold text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Quiet 1-line Integration Note if teammate tables are not yet migrated --}}
    @if (! $hasProducts || ! $hasTransactions)
        <p class="flex items-center gap-2 text-xs text-[#475569]">
            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
            <span>
                Angka akan terisi otomatis setelah tabel
                @if (! $hasProducts && ! $hasTransactions)
                    <code class="font-mono text-[#0F172A]">products</code> &amp; <code class="font-mono text-[#0F172A]">transactions</code>
                @elseif (! $hasProducts)
                    <code class="font-mono text-[#0F172A]">products</code>
                @else
                    <code class="font-mono text-[#0F172A]">transactions</code>
                @endif
                digabungkan.
            </span>
        </p>
    @endif

    {{-- 2. 4-Column KPI Bento Row --}}
    <section aria-label="Ringkasan metrik utama" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
        {{-- Card 1: Omzet --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-4 sm:p-6 flex flex-col justify-between gap-3 sm:gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-[12px] font-semibold text-[#475569] truncate">Omzet {{ $rangeLabel }}</span>
                <span class="w-9 h-9 sm:w-11 sm:h-11 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px] text-[#2563EB]" aria-hidden="true">payments</span>
                </span>
            </div>
            <div class="flex flex-wrap items-baseline justify-between gap-1.5">
                <span class="text-[16px] sm:text-[20px] xl:text-[24px] leading-tight font-bold text-[#0F172A] tabular-nums">
                    Rp {{ number_format($omzetPeriode, 0, ',', '.') }}
                </span>
                @if ($omzetChangePercent !== null)
                    <span class="text-[12px] font-semibold tabular-nums {{ $omzetChangePercent >= 0 ? 'text-[#2563EB]' : 'text-[#BA1A1A]' }}">
                        {{ $omzetChangePercent >= 0 ? '+' : '' }}{{ $omzetChangePercent }}%
                    </span>
                @endif
            </div>
            <span class="text-[12px] text-[#475569] tabular-nums">
                Toko {{ $formatShortRp($omzetToko) }} · WA {{ $formatShortRp($omzetWa) }}
            </span>
        </div>

        {{-- Card 2: Total Transaksi --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Total Transaksi</span>
                <span class="w-11 h-11 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#2563EB]" aria-hidden="true">receipt_long</span>
                </span>
            </div>
            <span class="text-[20px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                {{ number_format($totalTransaksi, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569] tabular-nums">
                {{ $transaksiToko }} Toko · {{ $transaksiWa }} WA · {{ $transaksiWeb }} Web
            </span>
        </div>

        {{-- Card 3: Pesanan WA Aktif --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Pesanan WA Aktif</span>
                <span class="w-11 h-11 rounded-[12px] bg-[#DBEAFE] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#1D4ED8]" aria-hidden="true">chat</span>
                </span>
            </div>
            <span class="text-[20px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                {{ number_format($pesananWaAktif, 0, ',', '.') }}
            </span>
            <span class="text-[12px] text-[#475569] tabular-nums">
                {{ $pesananMenunggu }} menunggu · {{ $pesananSiap }} siap diambil
            </span>
        </div>

        {{-- Card 4: Perlu Perhatian --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569] whitespace-nowrap">Perlu Perhatian</span>
                <span class="w-11 h-11 rounded-[12px] bg-[#FFE4E6] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#E11D48]" aria-hidden="true">warning</span>
                </span>
            </div>
            <span class="text-[20px] xl:text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums whitespace-nowrap">
                {{ number_format($totalAlerts, 0, ',', '.') }} / {{ $totalProduk }} SKU
            </span>
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] text-[#475569] tabular-nums">
                <a href="{{ route('products.index', ['status_stok' => 'menipis']) }}" class="font-semibold text-[#D97706] hover:underline">
                    {{ $lowStockProducts->count() }} stok menipis
                </a>
                <span>·</span>
                <a href="{{ route('products.index', ['status_expired' => 'dekat_30']) }}" class="font-semibold text-[#E11D48] hover:underline">
                    {{ $expiringProducts->count() }} dekat expired
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Analytics 2-Column Row (8 cols / 4 cols) --}}
    <section aria-label="Analitik penjualan" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left Card (8 cols): Omzet 7 Hari Terakhir --}}
        <div class="lg:col-span-8 rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-col gap-0.5">
                    <h2 class="text-[18px] font-bold text-[#0F172A]">Omzet 7 Hari Terakhir</h2>
                    <span class="text-[12px] text-[#475569]">Penjualan harian kasir toko &amp; WhatsApp</span>
                </div>
                <span class="px-3 py-1.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold tabular-nums whitespace-nowrap">
                    Rata-rata {{ $formatShortRp($avgDaily) }}/hari
                </span>
            </div>

            {{-- Airy Vertical Bar Chart --}}
            <div class="relative flex gap-4 pt-4">
                {{-- Y-Axis --}}
                <div class="flex flex-col justify-between text-right pb-8 pr-1 text-[12px] text-[#475569] tabular-nums shrink-0 h-60">
                    <span>{{ $formatShortRp($yMax) }}</span>
                    <span>{{ $formatShortRp((int) round($yMax * 0.67)) }}</span>
                    <span>{{ $formatShortRp((int) round($yMax * 0.33)) }}</span>
                    <span>Rp 0</span>
                </div>

                {{-- Plot Area --}}
                <div class="relative flex-1 min-w-0 flex flex-col">
                    <div class="relative h-52 flex items-end justify-between gap-2 sm:gap-5 px-2 sm:px-4 border-b border-[#E2E8F0]">
                        <div class="pointer-events-none absolute inset-x-0 top-0 border-t border-dashed border-[#E2E8F0]"></div>
                        <div class="pointer-events-none absolute inset-x-0 top-1/3 border-t border-dashed border-[#E2E8F0]"></div>
                        <div class="pointer-events-none absolute inset-x-0 top-2/3 border-t border-dashed border-[#E2E8F0]"></div>

                        @foreach ($dailyRevenue as $index => $day)
                            @php
                                $heightPercent = $day['total'] > 0 ? max(8, (int) round(($day['total'] / $yMax) * 100)) : 3;
                                $isLatest = $index === $dailyRevenue->count() - 1;
                            @endphp
                            <div class="group relative flex-1 h-full flex items-end justify-center">
                                <div class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity absolute -top-8 px-2.5 py-1 rounded-[10px] bg-[#0F172A] text-white text-[12px] font-semibold tabular-nums whitespace-nowrap z-10">
                                    Rp {{ number_format($day['total'], 0, ',', '.') }}
                                </div>
                                <div class="w-full max-w-8 rounded-t-[10px] transition-colors {{ $day['total'] > 0 ? ($isLatest ? 'bg-[#1D4ED8]' : 'bg-[#2563EB] group-hover:bg-[#1D4ED8]') : 'bg-[#F1F5F9]' }}"
                                     style="height: {{ $heightPercent }}%"></div>
                            </div>
                        @endforeach
                    </div>

                    {{-- X-Axis Labels --}}
                    <div class="flex items-center justify-between gap-2 sm:gap-5 px-2 sm:px-4 pt-3 text-center text-[12px] text-[#475569] tabular-nums">
                        @foreach ($dailyRevenue as $index => $day)
                            <span class="flex-1 {{ $index === $dailyRevenue->count() - 1 ? 'font-semibold text-[#0F172A]' : '' }}">
                                {{ $day['label'] }} {{ $day['date'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Card (4 cols): Penjualan per Kategori --}}
        <div class="lg:col-span-4 rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col justify-between gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-0.5">
                <h2 class="text-[18px] font-bold text-[#0F172A]">Penjualan per Kategori</h2>
                <span class="text-[12px] text-[#475569]">Kontribusi omzet ({{ strtolower($rangeLabel) }})</span>
            </div>

            @if ($categorySales->isNotEmpty())
                @php
                    $categoryTotal = (int) $categorySales->sum('total_omzet');
                    $offset = 0.0;
                @endphp
                {{-- Sleek Thin Donut Chart --}}
                <div class="relative flex items-center justify-center py-2">
                    <svg class="w-40 h-40 -rotate-90" viewBox="0 0 120 120" aria-label="Grafik donat penjualan per kategori">
                        <circle cx="60" cy="60" r="46" fill="none" stroke="#EFF6FF" stroke-width="11"></circle>
                        @foreach ($categorySales as $idx => $cat)
                            @php
                                $ratio = $categoryTotal > 0 ? ($cat->total_omzet / $categoryTotal) : 0;
                                $dashLen = round($ratio * $circumference, 2);
                                $color = $donutColors[$idx % count($donutColors)];
                                $currentOffset = round(-$offset, 2);
                                $offset += $dashLen;
                            @endphp
                            <circle cx="60" cy="60" r="46" fill="none" stroke="{{ $color }}" stroke-width="11"
                                    stroke-dasharray="{{ $dashLen }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $currentOffset }}"></circle>
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-[12px] font-semibold text-[#475569]">Total</span>
                        <span class="text-[16px] font-bold text-[#0F172A] tabular-nums">{{ $formatShortRp($categoryTotal) }}</span>
                    </div>
                </div>

                {{-- Spacious Vertical Legend --}}
                <div class="flex flex-col gap-3 text-[12px]">
                    @foreach ($categorySales as $idx => $cat)
                        @php
                            $pct = (int) round(($cat->total_omzet / $totalCategoryRevenue) * 100);
                            $color = $donutColors[$idx % count($donutColors)];
                        @endphp
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-2.5 h-2.5 shrink-0" viewBox="0 0 10 10" aria-hidden="true">
                                    <circle cx="5" cy="5" r="5" fill="{{ $color }}"></circle>
                                </svg>
                                <span class="text-[#0F172A] truncate">{{ $cat->nama_kategori }}</span>
                            </div>
                            <span class="text-[#475569] tabular-nums whitespace-nowrap">{{ $pct }}% · {{ $formatShortRp((int) $cat->total_omzet) }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="my-auto py-8 text-center">
                    <p class="text-xs font-medium text-[#475569]">Belum ada penjualan kategori</p>
                    <p class="mt-1 text-xs text-[#64748B]">Muncul otomatis saat transaksi masuk.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. Operational Alerts 2-Column Row (6 cols / 6 cols) --}}
    <section aria-label="Peringatan operasional" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left Card (6 cols): Peringatan Stok Menipis --}}
        <div class="lg:col-span-6 rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-[18px] font-bold text-[#0F172A]">Peringatan Stok Menipis</h2>
                <a href="{{ route('products.index', ['status_stok' => 'menipis']) }}" class="text-[12px] font-semibold text-[#2563EB] hover:underline whitespace-nowrap">
                    Lihat Semua Stok Menipis →
                </a>
            </div>

            <div class="flex flex-col gap-3">
                @forelse ($lowStockProducts as $item)
                    @php
                        $stockPct = $item->stok_minimum > 0 ? min(100, max(5, (int) round(($item->stok_saat_ini / $item->stok_minimum) * 100))) : 0;
                        $barColor = $item->stok_saat_ini <= 0 ? '#E11D48' : '#2563EB';
                    @endphp
                    <a href="{{ route('products.show', $item->id) }}"
                       class="flex items-center justify-between gap-3 py-2.5 px-3 rounded-[12px] bg-[#F7F8FC] hover:bg-[#EFF6FF] transition-colors">
                        <div class="min-w-0 flex flex-col">
                            <span class="text-[14px] font-semibold text-[#0F172A] truncate">{{ $item->nama_produk }}</span>
                            <span class="font-mono text-[12px] text-[#475569]">{{ $item->kode_sku }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold whitespace-nowrap shrink-0">
                            {{ $item->lokasi_penyimpanan }}
                        </span>
                        <div class="text-right shrink-0">
                            <div class="text-[12px] font-semibold text-[#0F172A] tabular-nums">
                                {{ $item->stok_saat_ini }} / {{ $item->stok_minimum }} pack
                            </div>
                            <div class="w-20 ml-auto mt-1.5 h-1.5 rounded-full bg-[#E2E8F0] overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ $stockPct }}%; background-color: {{ $barColor }};"></div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="py-8 text-center text-xs text-[#475569]">
                        {{ $hasProducts ? 'Semua stok berada di atas batas minimum.' : 'Menunggu data produk dari modul F-03.' }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right Card (6 cols): Produk Mendekati Expired --}}
        <div class="lg:col-span-6 rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-[18px] font-bold text-[#0F172A]">Produk Mendekati Expired</h2>
                <a href="{{ route('products.index', ['status_expired' => 'dekat_30']) }}"
                   class="px-2.5 py-1 rounded-full bg-[#FFDAD6] hover:bg-[#FFB4AB] text-[#93000A] text-[12px] font-semibold tabular-nums whitespace-nowrap transition-colors">
                    Lihat ≤ 30 hari →
                </a>
            </div>

            <div class="flex flex-col gap-3">
                @forelse ($expiringProducts as $item)
                    <a href="{{ route('products.show', $item->id) }}"
                       class="flex items-center justify-between gap-3 py-2.5 px-3 rounded-[12px] bg-[#F7F8FC] hover:bg-[#FFE4E6]/50 transition-colors">
                        <div class="min-w-0 flex flex-col">
                            <span class="text-[14px] font-semibold text-[#0F172A] truncate">{{ $item->nama_produk }}</span>
                            <span class="font-mono text-[12px] text-[#475569]">{{ $item->kode_sku }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#FFDAD6] text-[#93000A] text-[12px] font-semibold tabular-nums whitespace-nowrap shrink-0">
                            {{ \Carbon\Carbon::parse($item->tanggal_expired)->format('d M Y') }}
                        </span>
                        <span class="text-[14px] font-semibold text-[#0F172A] tabular-nums whitespace-nowrap shrink-0">
                            {{ $item->stok_saat_ini }} pcs
                        </span>
                    </a>
                @empty
                    <div class="py-8 text-center text-xs text-[#475569]">
                        {{ $hasProducts ? 'Tidak ada produk mendekati expired dalam 30 hari.' : 'Menunggu data produk dari modul F-03.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
