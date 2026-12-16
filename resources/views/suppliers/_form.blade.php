@php
    $isEdit = isset($supplier) && $supplier !== null;
    $selectedTermin = old('termin_pembayaran', $supplier?->termin_pembayaran ?? 'tunai');
    $previewName = old('nama_supplier', $supplier?->nama_supplier) ?: 'PT Sumber Pangan Beku';
    $previewPhone = old('nomor_telepon', $supplier?->nomor_telepon) ?: '0812-3456-7890';
    $previewItems = old('produk_dipasok', $supplier?->produk_dipasok) ?: 'Nugget, Sosis, Bakso';
@endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-1">
        <a href="{{ route('suppliers.index') }}"
           class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Supplier</span>
        </a>
        <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
            {{ $isEdit ? 'Edit Supplier' : 'Tambah Supplier' }}
        </h1>
        <p class="text-[14px] leading-[20px] text-[#475569]">
            {{ $isEdit
                ? 'Perbarui data pemasok, kontak telepon, produk dipasok, dan termin pembayaran.'
                : 'Daftarkan pemasok produk beku & bumbu beserta termin pembayarannya.' }}
        </p>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('suppliers.index') }}"
           class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
            Batal
        </a>
        <button type="submit"
                form="supplier-form"
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Supplier' }}</span>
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

<form id="supplier-form"
      action="{{ $isEdit ? route('suppliers.update', $supplier) : route('suppliers.store') }}"
      method="POST"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <input type="hidden" id="termin_pembayaran" name="termin_pembayaran" value="{{ $selectedTermin }}">

    <div class="lg:col-span-8 space-y-6">
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">1.</span>Informasi Pemasok
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_supplier" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Nama Supplier <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <input id="nama_supplier"
                           type="text"
                           name="nama_supplier"
                           value="{{ old('nama_supplier', $supplier?->nama_supplier) }}"
                           placeholder="Mis. PT Sumber Pangan Beku"
                           required
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>

                <div>
                    <label for="nomor_telepon" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input id="nomor_telepon"
                           type="text"
                           name="nomor_telepon"
                           value="{{ old('nomor_telepon', $supplier?->nomor_telepon) }}"
                           placeholder="Mis. 0812-3456-7890"
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="produk_dipasok" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                    Produk Dipasok
                </label>
                <input id="produk_dipasok"
                       type="text"
                       name="produk_dipasok"
                       value="{{ old('produk_dipasok', $supplier?->produk_dipasok) }}"
                       placeholder="Mis. Nugget, Sosis, Bakso"
                       class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
            </div>
        </section>

        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">2.</span>Termin Pembayaran <span class="text-[#BA1A1A]">*</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach ([
                    ['val' => 'tunai', 'label' => 'Tunai', 'icon' => 'payments'],
                    ['val' => 'transfer', 'label' => 'Transfer', 'icon' => 'account_balance'],
                    ['val' => 'tempo', 'label' => 'Tempo', 'icon' => 'schedule'],
                ] as $term)
                    <button type="button"
                            data-termin-btn="{{ $term['val'] }}"
                            data-termin-label="{{ $term['label'] }}"
                            class="h-12 px-4 rounded-xl border-[1.5px] flex items-center justify-center gap-2 text-[13px] font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $term['icon'] }}</span>
                        <span>{{ $term['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </section>
    </div>

    <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Pratinjau di Tabel</span>

        <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <p id="sup-preview-name" class="text-[14px] font-bold text-[#0F172A] truncate">{{ $previewName }}</p>
                <span id="sup-preview-termin" class="px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold shrink-0 capitalize">
                    {{ $selectedTermin }}
                </span>
            </div>
            <p id="sup-preview-phone" class="text-[12px] text-[#475569] tabular-nums">{{ $previewPhone }}</p>
            <p id="sup-preview-items" class="text-[12px] text-[#64748B]">{{ $previewItems }}</p>
        </div>
    </aside>
</form>

<script>
(() => {
    const $ = (id) => document.getElementById(id);
    const terminInput = $('termin_pembayaran');

    const syncTermin = () => {
        const val = terminInput?.value || 'tunai';
        document.querySelectorAll('[data-termin-btn]').forEach((btn) => {
            const active = btn.getAttribute('data-termin-btn') === val;
            btn.classList.toggle('border-[#2563EB]', active);
            btn.classList.toggle('bg-[#EFF6FF]', active);
            btn.classList.toggle('text-[#2563EB]', active);
            btn.classList.toggle('border-[#E2E8F0]', !active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-[#475569]', !active);
            if (active && $('sup-preview-termin')) {
                $('sup-preview-termin').textContent = btn.getAttribute('data-termin-label');
            }
        });
    };

    document.querySelectorAll('[data-termin-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (terminInput) terminInput.value = btn.getAttribute('data-termin-btn');
            syncTermin();
        });
    });

    const syncPreview = () => {
        if ($('sup-preview-name')) $('sup-preview-name').textContent = $('nama_supplier')?.value.trim() || 'PT Sumber Pangan Beku';
        if ($('sup-preview-phone')) $('sup-preview-phone').textContent = $('nomor_telepon')?.value.trim() || '0812-3456-7890';
        if ($('sup-preview-items')) $('sup-preview-items').textContent = $('produk_dipasok')?.value.trim() || 'Nugget, Sosis, Bakso';
    };
    ['nama_supplier', 'nomor_telepon', 'produk_dipasok'].forEach((id) => $(id)?.addEventListener('input', syncPreview));

    syncTermin();
})();
</script>
