@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page_title', 'Produk & Stok')

@section('content')
    @php
        $isLowStock = $product->stok_saat_ini <= $product->stok_minimum;
        $expiredAt = $product->tanggal_expired ? \Carbon\Carbon::parse($product->tanggal_expired) : null;
        $isExpired = $expiredAt ? $expiredAt->isPast() : false;
        $isNearExpired = $expiredAt && ! $isExpired && $expiredAt->lte(now()->addDays(30));
    @endphp

    {{-- 1. Header Row with Back Link & Top Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Produk &amp; Stok</span>
            </a>
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Detail Produk
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Informasi lengkap SKU, harga jual, kondisi stok, dan lokasi penyimpanan.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('products.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                Kembali
            </a>
            @if (auth()->user()->isPemilik())
                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                    <span>Edit Produk</span>
                </a>
            @endif
        </div>
    </div>

    {{-- 2. Main 2-Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- LEFT COLUMN (8 cols): 3 Section Cards --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Card 1: Informasi Dasar Produk --}}
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Dasar Produk
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Kode SKU</span>
                        <p class="mt-1 font-mono text-[15px] font-bold text-[#0F172A] tabular-nums">{{ $product->kode_sku }}</p>
                    </div>

                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Kategori</span>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold">
                                {{ $product->category->nama_kategori ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Nama Produk</span>
                    <p class="mt-1 text-[18px] font-bold text-[#0F172A]">{{ $product->nama_produk }}</p>
                </div>
            </section>

            {{-- Card 2: Pengaturan Harga --}}
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">2.</span>Pengaturan Harga
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4">
                        <span class="block text-[12px] font-semibold text-[#475569]">Harga Normal (Eceran)</span>
                        <p class="mt-1.5 text-[22px] leading-[28px] font-extrabold text-[#0F172A] tabular-nums">
                            Rp {{ number_format($product->harga_normal, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-[14px] bg-[#EFF6FF] p-4">
                        <span class="block text-[12px] font-semibold text-[#1D4ED8]">Harga Reseller (Mitra)</span>
                        <p class="mt-1.5 text-[22px] leading-[28px] font-extrabold text-[#2563EB] tabular-nums">
                            Rp {{ number_format($product->harga_reseller, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Card 3: Stok & Lokasi Penyimpanan --}}
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">3.</span>Stok &amp; Lokasi Penyimpanan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[12px] font-semibold text-[#475569]">Stok Saat Ini</span>
                            @if ($isLowStock)
                                <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-semibold">Menipis</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-[#DCFCE7] text-[#047857] text-[11px] font-semibold">Aman</span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-[20px] font-bold text-[#0F172A] tabular-nums">
                            {{ $product->stok_saat_ini }} <span class="text-[13px] font-medium text-[#64748B]">pack</span>
                        </p>
                    </div>

                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4">
                        <span class="block text-[12px] font-semibold text-[#475569]">Stok Minimum</span>
                        <p class="mt-1.5 text-[20px] font-bold text-[#0F172A] tabular-nums">
                            {{ $product->stok_minimum }} <span class="text-[13px] font-medium text-[#64748B]">pack</span>
                        </p>
                    </div>

                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[12px] font-semibold text-[#475569]">Tanggal Expired</span>
                            @if ($isExpired)
                                <span class="px-2 py-0.5 rounded-full bg-[#FFDAD6] text-[#93000A] text-[11px] font-semibold">Expired</span>
                            @elseif ($isNearExpired)
                                <span class="px-2 py-0.5 rounded-full bg-[#FFDAD6] text-[#93000A] text-[11px] font-semibold">&le; 30 Hari</span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-[16px] font-bold text-[#0F172A] tabular-nums">
                            {{ $expiredAt ? $expiredAt->translatedFormat('d M Y') : '-' }}
                        </p>
                    </div>
                </div>

                <div>
                    <span class="block mb-2 text-[12px] font-semibold text-[#475569]">Lokasi Penyimpanan</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach ([
                            ['val' => 'Freezer 1', 'icon' => 'ac_unit'],
                            ['val' => 'Freezer 2', 'icon' => 'ac_unit'],
                            ['val' => 'Gudang Kering', 'icon' => 'inventory_2'],
                        ] as $loc)
                            @php $isActiveLoc = $product->lokasi_penyimpanan === $loc['val']; @endphp
                            <div class="h-12 px-4 rounded-xl border-[1.5px] flex items-center justify-center gap-2 text-[13px] font-semibold {{ $isActiveLoc ? 'border-[#2563EB] bg-[#EFF6FF] text-[#2563EB]' : 'border-[#E2E8F0] bg-white text-[#94A3B8]' }}">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $loc['icon'] }}</span>
                                <span>{{ $loc['val'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- RIGHT COLUMN (4 cols): Foto Produk + Pratinjau & Aksi --}}
        <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Foto Produk</h2>
                <p class="mt-0.5 text-[12px] text-[#64748B]">Tampilan foto yang muncul di katalog &amp; tabel stok.</p>
            </div>

            <div class="rounded-[16px] border border-[#E2E8F0] bg-[#F7F8FC] p-4 flex items-center justify-center">
                <img src="{{ $product->gambar_url }}"
                     alt="{{ $product->nama_produk }}"
                     class="w-full max-h-64 aspect-square rounded-[12px] object-cover bg-white">
            </div>

            {{-- Pratinjau di Tabel --}}
            <div class="space-y-2 pt-2 border-t border-[#E2E8F0]">
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Pratinjau di Tabel</span>
                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-white border border-[#E2E8F0] overflow-hidden shrink-0">
                            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <p class="text-[13px] font-semibold text-[#0F172A] truncate">{{ $product->nama_produk }}</p>
                            <p class="text-[11px] text-[#64748B] truncate font-mono">{{ $product->kode_sku }} · {{ $product->lokasi_penyimpanan }}</p>
                        </div>
                    </div>
                    <span class="text-[13px] font-bold text-[#0F172A] tabular-nums shrink-0">
                        Rp {{ number_format($product->harga_normal, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if (auth()->user()->isPemilik())
                <div class="pt-2 border-t border-[#E2E8F0]">
                    <button type="button"
                            data-delete-url="{{ route('products.destroy', $product) }}"
                            data-delete-title="Hapus Produk?"
                            data-delete-name="{{ $product->nama_produk }}"
                            data-delete-meta="SKU: {{ $product->kode_sku }}"
                            class="w-full h-11 rounded-xl bg-[#FFDAD6] hover:bg-[#FFB4AB] text-[#93000A] text-[13px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                        <span>Hapus Produk</span>
                    </button>
                </div>
            @endif
        </aside>
    </div>

    @if (auth()->user()->isPemilik())
        @include('partials.delete-modal')
    @endif
@endsection
