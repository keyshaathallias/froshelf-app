@extends('layouts.app')

@section('title', 'Produk & Stok')
@section('page_title', 'Produk & Stok')

@section('content')
    {{-- 1. Page Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Produk &amp; Stok
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Pantau ketersediaan SKU, harga normal &amp; reseller, serta lokasi penyimpanan freezer.
            </p>
        </div>

        @if (auth()->user()->isPemilik())
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-[16px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors shrink-0 whitespace-nowrap shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                <span>Tambah Produk</span>
            </a>
        @endif
    </div>

    {{-- 2. 3-Column Clickable KPI Summary Row --}}
    <section aria-label="Ringkasan stok produk" class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6">
        {{-- Card 1: Total Produk Aktif --}}
        <a href="{{ route('products.index') }}"
           class="rounded-[20px] bg-white border {{ !request('status_stok') && !request('status_expired') ? 'border-[#2563EB] ring-1 ring-[#2563EB]/20' : 'border-[#E2E8F0] hover:border-[#93C5FD]' }} p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)] transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Total Produk Aktif</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#2563EB]" aria-hidden="true">inventory_2</span>
                </span>
            </div>
            <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                {{ number_format($totalSku, 0, ',', '.') }} SKU
            </span>
            <span class="text-[12px] text-[#475569] flex items-center justify-between gap-2">
                <span>Tersebar di {{ $totalLokasi }} lokasi</span>
                <span class="font-semibold text-[#2563EB]">Lihat semua →</span>
            </span>
        </a>

        {{-- Card 2: Stok Menipis --}}
        <a href="{{ route('products.index', ['status_stok' => 'menipis']) }}"
           class="rounded-[20px] bg-white border {{ request('status_stok') === 'menipis' ? 'border-[#D97706] ring-1 ring-[#D97706]/20' : 'border-[#E2E8F0] hover:border-[#FCD34D]' }} p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)] transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Stok Menipis</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#FEF3C7] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#D97706]" aria-hidden="true">shopping_cart</span>
                </span>
            </div>
            <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                {{ number_format($stokMenipisCount, 0, ',', '.') }} SKU
            </span>
            <span class="text-[12px] font-medium {{ $stokMenipisCount === 0 ? 'text-[#059669]' : 'text-[#D97706]' }} flex items-center justify-between gap-2">
                <span>{{ $stokMenipisCount === 0 ? 'Semua stok aman' : 'Klik untuk lihat daftar' }}</span>
                <span>→</span>
            </span>
        </a>

        {{-- Card 3: Mendekati Expired (<= 30 Hari) --}}
        <a href="{{ route('products.index', ['status_expired' => 'dekat_30']) }}"
           class="col-span-2 md:col-span-1 rounded-[20px] bg-white border {{ request('status_expired') === 'dekat_30' ? 'border-[#E11D48] ring-1 ring-[#E11D48]/20' : 'border-[#E2E8F0] hover:border-[#FDA4AF]' }} p-6 flex flex-col justify-between gap-3 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)] transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#475569]">Mendekati Expired (&le; 30 Hari)</span>
                <span class="w-10 h-10 rounded-[12px] bg-[#FFE4E6] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-[#E11D48]" aria-hidden="true">event_busy</span>
                </span>
            </div>
            <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                {{ number_format($mendekatiExpiredCount, 0, ',', '.') }} SKU
            </span>
            <span class="text-[12px] font-medium text-[#E11D48] flex items-center justify-between gap-2">
                <span>{{ $mendekatiExpiredCount > 0 ? 'Klik untuk lihat produk' : 'Semua masa simpan aman' }}</span>
                <span>→</span>
            </span>
        </a>
    </section>

    {{-- 3. Main Products Table Card --}}
    <section aria-label="Tabel daftar produk" class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        @if (request('status_stok') === 'menipis' || request('status_expired') === 'dekat_30')
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl px-4 py-2.5 text-[13px] font-medium {{ request('status_expired') === 'dekat_30' ? 'bg-[#FFE4E6] text-[#93000A]' : 'bg-[#FEF3C7] text-[#B45309]' }}">
                <span>
                    @if (request('status_expired') === 'dekat_30')
                        Menampilkan khusus <strong>Produk Mendekati Expired (&le; 30 Hari)</strong> — diurutkan dari yang paling cepat kedaluwarsa.
                    @else
                        Menampilkan khusus <strong>Produk Stok Menipis</strong> — diurutkan dari sisa stok paling sedikit.
                    @endif
                </span>
                <a href="{{ route('products.index') }}" class="font-bold underline whitespace-nowrap">
                    Tampilkan Semua Produk
                </a>
            </div>
        @endif

        {{-- Integrated Filter Toolbar --}}
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama produk atau SKU..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[14px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition-colors">
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <select name="lokasi" aria-label="Filter lokasi" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Semua Lokasi</option>
                    <option value="Freezer 1" @selected(request('lokasi') === 'Freezer 1')>Freezer 1</option>
                    <option value="Freezer 2" @selected(request('lokasi') === 'Freezer 2')>Freezer 2</option>
                    <option value="Gudang Kering" @selected(request('lokasi') === 'Gudang Kering')>Gudang Kering</option>
                </select>

                <select name="category_id" aria-label="Filter kategori" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="harga" aria-label="Filter kisaran harga" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="">Kisaran Harga</option>
                    <option value="lt_20000" @selected(request('harga') === 'lt_20000')>&lt; Rp 20.000</option>
                    <option value="20000_40000" @selected(request('harga') === '20000_40000')>Rp 20.000 – Rp 40.000</option>
                    <option value="gt_40000" @selected(request('harga') === 'gt_40000')>&gt; Rp 40.000</option>
                </select>

                <select name="sort" aria-label="Urutkan produk" onchange="this.form.submit()"
                        class="px-3 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="nama_asc" @selected(request('sort', 'nama_asc') === 'nama_asc')>Urutkan: Nama A–Z</option>
                    <option value="nama_desc" @selected(request('sort') === 'nama_desc')>Urutkan: Nama Z–A</option>
                    <option value="harga_asc" @selected(request('sort') === 'harga_asc')>Harga Terendah</option>
                    <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga Tertinggi</option>
                    <option value="stok_asc" @selected(request('sort') === 'stok_asc')>Stok Tersedikit</option>
                    <option value="expired_asc" @selected(request('sort') === 'expired_asc')>Expired Terdekat</option>
                </select>

                @if (request()->hasAny(['search', 'lokasi', 'category_id', 'harga', 'sort']))
                    <a href="{{ route('products.index') }}"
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
                        <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Gambar</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Produk &amp; SKU</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Kategori</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Harga (Normal / Reseller)</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Stok</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Expired</th>
                        <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($products as $prod)
                        @php
                            $isLowStock = $prod->stok_saat_ini <= $prod->stok_minimum;
                            $isOutOfStock = $prod->stok_saat_ini <= 0;
                            $stockBadgeClass = $isOutOfStock
                                ? 'bg-[#FFE4E6] text-[#93000A]'
                                : ($isLowStock ? 'bg-[#FEF3C7] text-[#B45309]' : 'bg-[#DCFCE7] text-[#047857]');

                            $expDate = $prod->tanggal_expired ? \Carbon\Carbon::parse($prod->tanggal_expired) : null;
                            $isNearExpired = $expDate && $expDate->lte(now()->addDays(30));
                        @endphp
                        <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                            <td class="py-3.5 pr-3 align-middle whitespace-nowrap">
                                <img src="{{ $prod->gambar_url }}"
                                     alt="{{ $prod->nama_produk }}"
                                     class="h-10 w-10 rounded-full object-cover border border-[#E2E8F0] bg-[#F7F8FC]">
                            </td>
                            <td class="py-3.5 px-3 align-middle">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-[14px] font-semibold text-[#0F172A]">{{ $prod->nama_produk }}</span>
                                    <span class="font-mono text-[12px] text-[#64748B]">{{ $prod->kode_sku }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 align-middle whitespace-nowrap text-[13px] text-[#475569]">
                                {{ $prod->category->nama_kategori ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 align-middle text-right whitespace-nowrap">
                                <div class="flex flex-col items-end gap-0.5">
                                    <span class="text-[14px] font-semibold text-[#0F172A] tabular-nums">
                                        Rp {{ number_format($prod->harga_normal, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[12px] text-[#64748B] tabular-nums">
                                        Reseller: Rp {{ number_format($prod->harga_reseller, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold tabular-nums {{ $stockBadgeClass }}">
                                    {{ $prod->stok_saat_ini }} pack
                                </span>
                            </td>
                            <td class="py-3.5 px-3 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold">
                                    {{ $prod->lokasi_penyimpanan }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 align-middle whitespace-nowrap">
                                @if ($expDate)
                                    @if ($isNearExpired)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#FFE4E6] text-[#93000A] text-[12px] font-semibold tabular-nums">
                                            {{ $expDate->translatedFormat('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-[13px] text-[#475569] tabular-nums">
                                            {{ $expDate->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-[13px] text-[#64748B]">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 pl-3 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('products.show', $prod) }}"
                                       title="Lihat Detail"
                                       aria-label="Lihat {{ $prod->nama_produk }}"
                                       class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                    </a>
                                    @if (auth()->user()->isPemilik())
                                        <a href="{{ route('products.edit', $prod) }}"
                                           title="Ubah Produk"
                                           aria-label="Ubah {{ $prod->nama_produk }}"
                                           class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <button type="button"
                                                data-delete-url="{{ route('products.destroy', $prod) }}"
                                                data-delete-title="Hapus Produk?"
                                                data-delete-name="{{ $prod->nama_produk }}"
                                                data-delete-meta="SKU: {{ $prod->kode_sku }}"
                                                title="Hapus Produk"
                                                aria-label="Hapus {{ $prod->nama_produk }}"
                                                class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/50 transition-colors">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-[#64748B]" aria-hidden="true">inventory_2</span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">Belum ada data produk</span>
                                    <span class="text-[13px] text-[#475569]">Klik "+ Tambah Produk" atau ubah kata kunci pencarian.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Clean Pagination Footer --}}
        @if ($products->total() > 0)
            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <span class="text-[12px] text-[#475569] tabular-nums">
                    Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
                </span>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </section>

    @if (auth()->user()->isPemilik())
        @include('partials.delete-modal')
    @endif
@endsection
