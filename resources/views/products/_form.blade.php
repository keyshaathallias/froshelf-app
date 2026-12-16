@php
    $isEdit = isset($product) && $product !== null;
    $existingImage = $isEdit ? $product->gambar_url : null;
    $selectedCategoryId = old('category_id', $product?->category_id);
    $selectedCat = $categories->firstWhere('id', $selectedCategoryId);
    $selectedLokasi = old('lokasi_penyimpanan', $product?->lokasi_penyimpanan ?? 'Freezer 1');
    $previewName = old('nama_produk', $product?->nama_produk) ?: 'Nugget Ayam Kanzler ...';
    $previewSku = old('kode_sku', $product?->kode_sku) ?: 'KNZ-015';
    $previewPrice = (int) (old('harga_normal', $product?->harga_normal) ?: 48000);
    $todayDate = now()->toDateString();
    $existingExpDate = $isEdit ? optional($product->tanggal_expired)->format('Y-m-d') : null;
    $minExpDate = ($existingExpDate && $existingExpDate < $todayDate) ? $existingExpDate : $todayDate;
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
            {{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}
        </h1>
        <p class="text-[14px] leading-[20px] text-[#475569]">
            {{ $isEdit
                ? 'Perbarui detail SKU, harga, stok, lokasi penyimpanan, atau foto produk.'
                : 'Lengkapi detail SKU, harga, stok, lokasi penyimpanan, dan foto produk.' }}
        </p>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('products.index') }}"
           class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
            Batal
        </a>
        <button type="submit"
                form="product-form"
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</span>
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

<form id="product-form"
      action="{{ $isEdit ? route('products.update', $product) : route('products.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <input type="hidden" id="category_id" name="category_id" value="{{ $selectedCategoryId }}">
    <input type="hidden" id="lokasi_penyimpanan" name="lokasi_penyimpanan" value="{{ $selectedLokasi }}">

    {{-- LEFT COLUMN (8 cols): 3 Section Cards --}}
    <div class="lg:col-span-8 space-y-6">
        {{-- Card 1: Informasi Dasar Produk --}}
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Dasar Produk
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="kode_sku" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Kode SKU <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <input id="kode_sku"
                           type="text"
                           name="kode_sku"
                           value="{{ old('kode_sku', $product?->kode_sku) }}"
                           placeholder="Mis. KNZ-015"
                           required
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>

                {{-- Custom Dropdown Kategori --}}
                <div class="relative" data-custom-dropdown="category">
                    <span class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Kategori <span class="text-[#BA1A1A]">*</span>
                    </span>
                    <button type="button"
                            id="cat-dropdown-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-left text-sm flex items-center justify-between gap-2 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 transition-colors {{ $selectedCat ? 'text-[#0F172A]' : 'text-[#94A3B8]' }}">
                        <span id="cat-dropdown-label" class="truncate">{{ $selectedCat ? $selectedCat->nama_kategori : 'Pilih kategori produk...' }}</span>
                        <span class="material-symbols-outlined text-[18px] text-[#64748B] shrink-0" aria-hidden="true">expand_more</span>
                    </button>

                    <div id="cat-dropdown-menu"
                         role="listbox"
                         class="hidden absolute z-30 mt-1.5 w-full rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg max-h-60 overflow-y-auto">
                        @foreach ($categories as $cat)
                            <button type="button"
                                    role="option"
                                    data-cat-option="{{ $cat->id }}"
                                    data-label="{{ $cat->nama_kategori }}"
                                    class="w-full text-left rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-[#EFF6FF] hover:text-[#2563EB] {{ (string) $selectedCategoryId === (string) $cat->id ? 'bg-[#EFF6FF] text-[#2563EB] font-medium' : 'text-[#0F172A]' }}">
                                {{ $cat->nama_kategori }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label for="nama_produk" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                    Nama Produk <span class="text-[#BA1A1A]">*</span>
                </label>
                <input id="nama_produk"
                       type="text"
                       name="nama_produk"
                       value="{{ old('nama_produk', $product?->nama_produk) }}"
                       placeholder="Mis. Nugget Ayam Kanzler 500g"
                       required
                       class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
            </div>
        </section>

        {{-- Card 2: Pengaturan Harga --}}
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">2.</span>Pengaturan Harga
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="harga_normal" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Harga Normal <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <div class="relative flex items-center h-12 rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/20">
                        <span class="text-sm font-semibold text-[#64748B] mr-2 select-none">Rp</span>
                        <input id="harga_normal"
                               type="number"
                               name="harga_normal"
                               value="{{ old('harga_normal', $product?->harga_normal) }}"
                               placeholder="48000"
                               required
                               min="0"
                               class="h-full w-full border-0 bg-transparent p-0 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                </div>

                <div>
                    <label for="harga_reseller" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Harga Reseller <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <div class="relative flex items-center h-12 rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/20">
                        <span class="text-sm font-semibold text-[#64748B] mr-2 select-none">Rp</span>
                        <input id="harga_reseller"
                               type="number"
                               name="harga_reseller"
                               value="{{ old('harga_reseller', $product?->harga_reseller) }}"
                               placeholder="43000"
                               required
                               min="0"
                               class="h-full w-full border-0 bg-transparent p-0 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                </div>
            </div>
        </section>

        {{-- Card 3: Stok & Lokasi Penyimpanan --}}
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">3.</span>Stok &amp; Lokasi Penyimpanan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="stok_saat_ini" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Stok Saat Ini <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <div class="relative flex items-center h-12 rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/20">
                        <input id="stok_saat_ini"
                               type="number"
                               name="stok_saat_ini"
                               value="{{ old('stok_saat_ini', $product?->stok_saat_ini) }}"
                               placeholder="50"
                               required
                               min="0"
                               class="h-full w-full border-0 bg-transparent p-0 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <span class="text-xs font-medium text-[#64748B] ml-2 select-none">pack</span>
                    </div>
                </div>

                <div>
                    <label for="stok_minimum" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Stok Minimum <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <div class="relative flex items-center h-12 rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/20">
                        <input id="stok_minimum"
                               type="number"
                               name="stok_minimum"
                               value="{{ old('stok_minimum', $product?->stok_minimum) }}"
                               placeholder="10"
                               required
                               min="0"
                               class="h-full w-full border-0 bg-transparent p-0 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <span class="text-xs font-medium text-[#64748B] ml-2 select-none">pack</span>
                    </div>
                </div>

                <div>
                    <label for="tanggal_expired" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Tanggal Expired <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <input id="tanggal_expired"
                           type="date"
                           name="tanggal_expired"
                           value="{{ old('tanggal_expired', optional($product?->tanggal_expired)->format('Y-m-d')) }}"
                           min="{{ $minExpDate }}"
                           required
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>
            </div>

            <div>
                <span class="block mb-2 text-[12px] font-semibold text-[#475569]">
                    Lokasi Penyimpanan <span class="text-[#BA1A1A]">*</span>
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach ([
                        ['val' => 'Freezer 1', 'icon' => 'ac_unit'],
                        ['val' => 'Freezer 2', 'icon' => 'ac_unit'],
                        ['val' => 'Gudang Kering', 'icon' => 'inventory_2'],
                    ] as $loc)
                        <button type="button"
                                data-lokasi-btn="{{ $loc['val'] }}"
                                class="h-12 px-4 rounded-xl border-[1.5px] flex items-center justify-center gap-2 text-[13px] font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $loc['icon'] }}</span>
                            <span>{{ $loc['val'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    {{-- RIGHT COLUMN (4 cols): Foto Produk + Pratinjau di Tabel --}}
    <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <div>
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                Foto Produk @if (!$isEdit)<span class="text-[#BA1A1A]">*</span>@endif
            </h2>
            <p class="mt-0.5 text-[12px] text-[#64748B]">
                {{ $isEdit
                    ? 'Opsional · Biarkan kosong jika tidak ingin mengganti foto. JPG, PNG, WEBP (maks. 2 MB)'
                    : 'Wajib diisi · JPG, PNG, WEBP (maks. 2 MB)' }}
            </p>
        </div>

        {{-- Dropzone Upload --}}
        <label for="gambar"
               id="gambar-dropzone"
               class="relative flex flex-col items-center justify-center text-center rounded-[16px] border-2 border-dashed border-[#CBD5E1] bg-[#F7F8FC] px-5 py-8 cursor-pointer hover:border-[#2563EB] hover:bg-[#EFF6FF]/40 transition-colors">
            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" {{ $isEdit ? '' : 'required' }} class="sr-only">

            <div id="upload-placeholder" class="{{ $existingImage ? 'hidden' : 'flex' }} flex-col items-center gap-2.5 py-2">
                <span class="w-11 h-11 rounded-[12px] bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">cloud_upload</span>
                </span>
                <span class="text-[13px] font-semibold text-[#0F172A]">Klik untuk unggah atau seret foto ke sini</span>
                <span class="text-[12px] text-[#64748B]">Rasio 1:1 disarankan agar rapi di katalog</span>
            </div>

            <img id="dropzone-preview"
                 src="{{ $existingImage ?? '' }}"
                 alt="{{ $isEdit ? $product->nama_produk : 'Preview foto produk' }}"
                 class="{{ $existingImage ? '' : 'hidden' }} max-h-48 w-auto rounded-[12px] object-cover">

            @if ($isEdit)
                <span class="mt-3 text-[12px] font-medium text-[#2563EB]">Klik atau seret foto baru untuk mengganti</span>
            @endif
        </label>

        {{-- Pratinjau di Tabel --}}
        <div class="space-y-2 pt-2 border-t border-[#E2E8F0]">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Pratinjau di Tabel</span>
            <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-[10px] bg-white border border-[#E2E8F0] flex items-center justify-center overflow-hidden shrink-0">
                        <span id="preview-thumb-icon" class="{{ $existingImage ? 'hidden' : '' }} material-symbols-outlined text-[18px] text-[#94A3B8]" aria-hidden="true">image</span>
                        <img id="preview-thumb-img"
                             src="{{ $existingImage ?? '' }}"
                             alt="{{ $isEdit ? $product->nama_produk : '' }}"
                             class="{{ $existingImage ? '' : 'hidden' }} w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <p id="preview-name" class="text-[13px] font-semibold text-[#0F172A] truncate">{{ $previewName }}</p>
                        <p id="preview-meta" class="text-[11px] text-[#64748B] truncate font-mono">{{ $previewSku }} · {{ $selectedLokasi }}</p>
                    </div>
                </div>
                <span id="preview-price" class="text-[13px] font-bold text-[#0F172A] tabular-nums shrink-0">Rp {{ number_format($previewPrice, 0, ',', '.') }}</span>
            </div>
        </div>
    </aside>
</form>

<script>
(() => {
    const $ = (id) => document.getElementById(id);

    // Custom Category Dropdown
    const catTrigger = $('cat-dropdown-trigger');
    const catMenu = $('cat-dropdown-menu');
    catTrigger?.addEventListener('click', (e) => {
        e.stopPropagation();
        catMenu.classList.toggle('hidden');
    });
    document.querySelectorAll('[data-cat-option]').forEach((opt) => {
        opt.addEventListener('click', () => {
            const val = opt.getAttribute('data-cat-option');
            $('category_id').value = val;
            $('cat-dropdown-label').textContent = opt.getAttribute('data-label');
            catTrigger.classList.remove('text-[#94A3B8]');
            catTrigger.classList.add('text-[#0F172A]');
            document.querySelectorAll('[data-cat-option]').forEach((o) => {
                const active = o.getAttribute('data-cat-option') === val;
                o.classList.toggle('bg-[#EFF6FF]', active);
                o.classList.toggle('text-[#2563EB]', active);
                o.classList.toggle('font-medium', active);
            });
            catMenu.classList.add('hidden');
        });
    });

    // Lokasi Penyimpanan Button Group
    const syncLokasi = () => {
        const val = $('lokasi_penyimpanan').value;
        document.querySelectorAll('[data-lokasi-btn]').forEach((btn) => {
            const active = btn.getAttribute('data-lokasi-btn') === val;
            btn.classList.toggle('border-[#2563EB]', active);
            btn.classList.toggle('bg-[#EFF6FF]', active);
            btn.classList.toggle('text-[#2563EB]', active);
            btn.classList.toggle('border-[#E2E8F0]', !active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-[#475569]', !active);
        });
        updatePreview();
    };
    document.querySelectorAll('[data-lokasi-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            $('lokasi_penyimpanan').value = btn.getAttribute('data-lokasi-btn');
            syncLokasi();
        });
    });

    // Live Pratinjau di Tabel
    const updatePreview = () => {
        const name = $('nama_produk').value.trim() || 'Nugget Ayam Kanzler ...';
        const sku = $('kode_sku').value.trim() || 'KNZ-015';
        const loc = $('lokasi_penyimpanan').value || 'Freezer 1';
        const rawPrice = $('harga_normal').value;
        const price = rawPrice !== '' ? (parseInt(rawPrice, 10) || 0) : 48000;
        $('preview-name').textContent = name;
        $('preview-meta').textContent = `${sku} · ${loc}`;
        $('preview-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
    };
    ['nama_produk', 'kode_sku', 'harga_normal'].forEach((id) => $(id)?.addEventListener('input', updatePreview));

    // Image Upload + Drag & Drop Preview
    const showImagePreview = (file) => {
        if (!file) return;
        const url = URL.createObjectURL(file);
        $('upload-placeholder')?.classList.add('hidden');
        const dropPreview = $('dropzone-preview');
        dropPreview.src = url;
        dropPreview.classList.remove('hidden');

        $('preview-thumb-icon')?.classList.add('hidden');
        const thumb = $('preview-thumb-img');
        thumb.src = url;
        thumb.classList.remove('hidden');
    };

    $('gambar')?.addEventListener('change', (e) => showImagePreview(e.target.files?.[0]));

    const dropzone = $('gambar-dropzone');
    dropzone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-[#2563EB]', 'bg-[#EFF6FF]');
    });
    dropzone?.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-[#2563EB]', 'bg-[#EFF6FF]');
    });
    dropzone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-[#2563EB]', 'bg-[#EFF6FF]');
        const file = e.dataTransfer?.files?.[0];
        if (file && $('gambar')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            $('gambar').files = dt.files;
            showImagePreview(file);
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-custom-dropdown="category"]')) {
            catMenu?.classList.add('hidden');
        }
    });

    syncLokasi();
})();
</script>
