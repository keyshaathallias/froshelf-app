@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page_title', 'Kategori')

@section('content')
    @php $productCount = $category->products()->count(); @endphp

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
            <a href="{{ route('categories.index') }}"
               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Kategori</span>
            </a>
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Detail Kategori
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Informasi pengelompokan produk dan jumlah SKU terdaftar.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('categories.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                Kembali
            </a>
            <a href="{{ route('categories.edit', $category) }}"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                <span>Edit Kategori</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8">
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Kategori
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Nama Kategori</span>
                        <p class="mt-1 text-[16px] font-bold text-[#0F172A]">{{ $category->nama_kategori }}</p>
                    </div>
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Jumlah Produk</span>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold tabular-nums">
                                {{ $productCount }} SKU
                            </span>
                        </div>
                    </div>
                </div>

                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Deskripsi</span>
                    <p class="mt-1 text-[14px] text-[#0F172A]">{{ $category->deskripsi ?: '-' }}</p>
                </div>

                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Dibuat Pada</span>
                    <p class="mt-1 text-[13px] font-medium text-[#475569] tabular-nums">{{ $category->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Aksi Cepat</span>
            <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
               class="w-full h-11 rounded-xl border border-[#E2E8F0] bg-[#F7F8FC] hover:bg-[#EFF6FF] hover:border-[#BFDBFE] hover:text-[#2563EB] text-[13px] font-semibold text-[#0F172A] inline-flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span>
                <span>Lihat Produk di Kategori Ini</span>
            </a>

            <div class="pt-2 border-t border-[#E2E8F0]">
                <button type="button"
                        data-delete-url="{{ route('categories.destroy', $category) }}"
                        data-delete-title="Hapus Kategori?"
                        data-delete-name="{{ $category->nama_kategori }}"
                        data-delete-meta="{{ $productCount }} SKU terdaftar"
                        class="w-full h-11 rounded-xl border border-[#BA1A1A]/25 bg-[#FFDAD6]/40 hover:bg-[#FFDAD6] text-[#93000A] text-[13px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                    <span>Hapus Kategori</span>
                </button>
            </div>
        </aside>
    </div>

    @include('partials.delete-modal')
@endsection
