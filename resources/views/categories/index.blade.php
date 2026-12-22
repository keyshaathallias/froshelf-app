@extends('layouts.app')

@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
    {{-- 1. Page Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Data Kategori
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Kelompokkan produk frozen food dan bumbu gudang agar mudah dicari di kasir &amp; katalog.
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-[16px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors shrink-0 whitespace-nowrap shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
            <span>Tambah Kategori</span>
        </a>
    </div>

    {{-- 2. 3-Column KPI Summary Row (Squircle icon on left) --}}
    <section aria-label="Ringkasan kategori" class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6">
        {{-- Card 1: Total Kategori --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <span class="w-11 h-11 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">category</span>
            </span>
            <div class="flex flex-col gap-0.5 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Total Kategori</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                    {{ number_format($totalKategori, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Card 2: Total SKU Terdaftar --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <span class="w-11 h-11 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">inventory_2</span>
            </span>
            <div class="flex flex-col gap-0.5 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Total SKU Terdaftar</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                    {{ number_format($totalSku, 0, ',', '.') }} SKU
                </span>
            </div>
        </div>

        {{-- Card 3: Kategori Terbanyak --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <span class="w-11 h-11 rounded-[12px] bg-[#DCFCE7] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#059669]" aria-hidden="true">trending_up</span>
            </span>
            <div class="flex flex-col gap-0.5 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Kategori Terbanyak</span>
                <span class="text-[18px] leading-[24px] font-bold text-[#0F172A] truncate">
                    {{ $topCategory->nama_kategori ?? '-' }}
                </span>
                <span class="text-[12px] text-[#475569] tabular-nums">
                    {{ $topCategory->products_count ?? 0 }} produk aktif
                </span>
            </div>
        </div>
    </section>

    {{-- 3. Main Categories Table Card --}}
    <section aria-label="Tabel daftar kategori" class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        {{-- Integrated Filter Toolbar --}}
        <form method="GET" action="{{ route('categories.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama kategori atau deskripsi..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[14px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition-colors">
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <select name="sort" aria-label="Urutkan kategori" onchange="this.form.submit()"
                        class="px-3.5 py-2.5 pr-8 rounded-[12px] bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="az" @selected(request('sort', 'az') === 'az')>Urutkan: A–Z</option>
                    <option value="za" @selected(request('sort') === 'za')>Urutkan: Z–A</option>
                    <option value="most_products" @selected(request('sort') === 'most_products')>Produk Terbanyak</option>
                    <option value="newest" @selected(request('sort') === 'newest')>Terbaru</option>
                </select>

                @if (request()->hasAny(['search', 'sort']))
                    <a href="{{ route('categories.index') }}"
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
                        <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Nama Kategori</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Deskripsi</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Jumlah Produk</th>
                        <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @php
                        $catStyles = [
                            ['icon' => 'lunch_dining', 'bg' => '#EFF6FF', 'fg' => '#2563EB'],
                            ['icon' => 'set_meal', 'bg' => '#E0F2FE', 'fg' => '#0284C7'],
                            ['icon' => 'fastfood', 'bg' => '#EEF2FF', 'fg' => '#4F46E5'],
                            ['icon' => 'kitchen', 'bg' => '#DCFCE7', 'fg' => '#059669'],
                        ];
                    @endphp
                    @forelse ($categories as $idx => $cat)
                        @php
                            $style = $catStyles[$idx % count($catStyles)];
                        @endphp
                        <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                            <td class="py-4 pr-3 align-middle whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-[10px] flex items-center justify-center shrink-0"
                                          style="background-color: {{ $style['bg'] }}; color: {{ $style['fg'] }};">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $style['icon'] }}</span>
                                    </span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">{{ $cat->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle text-[13px] text-[#475569]">
                                {{ $cat->deskripsi ?: '-' }}
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold tabular-nums">
                                    {{ $cat->products_count }} SKU
                                </span>
                            </td>
                            <td class="py-4 pl-3 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('categories.show', $cat) }}"
                                       title="Lihat Detail"
                                       aria-label="Lihat {{ $cat->nama_kategori }}"
                                       class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                    </a>
                                    <a href="{{ route('categories.edit', $cat) }}"
                                       title="Ubah Kategori"
                                       aria-label="Ubah {{ $cat->nama_kategori }}"
                                       class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <button type="button"
                                            data-delete-url="{{ route('categories.destroy', $cat) }}"
                                            data-delete-title="Hapus Kategori?"
                                            data-delete-name="{{ $cat->nama_kategori }}"
                                            data-delete-meta="{{ $cat->products_count }} SKU terdaftar"
                                            title="Hapus Kategori"
                                            aria-label="Hapus {{ $cat->nama_kategori }}"
                                            class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/50 transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-[#64748B]" aria-hidden="true">category</span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">Belum ada data kategori</span>
                                    <span class="text-[13px] text-[#475569]">Klik "+ Tambah Kategori" atau ubah kata kunci pencarian.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Clean Pagination Footer --}}
        @if ($categories->total() > 0)
            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <span class="text-[12px] text-[#475569] tabular-nums">
                    Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
                </span>
                <div>
                    {{ $categories->links() }}
                </div>
            </div>
        @endif
    </section>

    @include('partials.delete-modal')
@endsection
