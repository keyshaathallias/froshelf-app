@php
    $isEdit = isset($category) && $category !== null;
    $previewName = old('nama_kategori', $category?->nama_kategori) ?: 'Nugget & Sosis';
    $previewDesc = old('deskripsi', $category?->deskripsi) ?: 'Produk nugget dan sosis beku siap goreng';
@endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-1">
        <a href="{{ route('categories.index') }}"
           class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Kategori</span>
        </a>
        <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
            {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}
        </h1>
        <p class="text-[14px] leading-[20px] text-[#475569]">
            {{ $isEdit
                ? 'Perbarui nama kategori dan deskripsi pengelompokan produk.'
                : 'Kelompokkan produk frozen food dan bumbu gudang agar mudah dicari.' }}
        </p>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('categories.index') }}"
           class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
            Batal
        </a>
        <button type="submit"
                form="category-form"
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}</span>
        </button>
    </div>
</div>

@if ($errors->any())
    <div class="rounded-[16px] border border-[#BA1A1A]/30 bg-[#FFDAD6] px-4 py-3 text-[13px] text-[#93000A]" role="alert">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form id="category-form"
      action="{{ $isEdit ? route('categories.update', $category) : route('categories.store') }}"
      method="POST"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="lg:col-span-8">
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Kategori
            </h2>

            <div>
                <label for="nama_kategori" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                    Nama Kategori <span class="text-[#BA1A1A]">*</span>
                </label>
                <input id="nama_kategori"
                       type="text"
                       name="nama_kategori"
                       value="{{ old('nama_kategori', $category?->nama_kategori) }}"
                       placeholder="Mis. Nugget & Sosis"
                       required
                       class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
            </div>

            <div>
                <label for="deskripsi" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                    Deskripsi <span class="text-[#94A3B8] font-normal">(Opsional)</span>
                </label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="4"
                          placeholder="Mis. Produk nugget, sosis, dan olahan ayam beku..."
                          class="w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 py-3 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">{{ old('deskripsi', $category?->deskripsi) }}</textarea>
            </div>
        </section>
    </div>

    <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Pratinjau di Tabel</span>

        <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4 space-y-3">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-[10px] bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">category</span>
                </span>
                <div class="min-w-0">
                    <p id="cat-preview-name" class="text-[14px] font-bold text-[#0F172A] truncate">{{ $previewName }}</p>
                    <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold tabular-nums">
                        {{ $isEdit ? ($category->products()->count() . ' SKU') : '0 SKU' }}
                    </span>
                </div>
            </div>
            <p id="cat-preview-desc" class="text-[12px] text-[#475569] leading-relaxed">{{ $previewDesc }}</p>
        </div>
    </aside>
</form>

<script>
(() => {
    const nameInput = document.getElementById('nama_kategori');
    const descInput = document.getElementById('deskripsi');
    const namePreview = document.getElementById('cat-preview-name');
    const descPreview = document.getElementById('cat-preview-desc');

    const sync = () => {
        if (namePreview) namePreview.textContent = nameInput?.value.trim() || 'Nugget & Sosis';
        if (descPreview) descPreview.textContent = descInput?.value.trim() || 'Produk nugget dan sosis beku siap goreng';
    };

    nameInput?.addEventListener('input', sync);
    descInput?.addEventListener('input', sync);
})();
</script>
