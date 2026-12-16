@php
    $isEdit = isset($customer) && $customer !== null;
    $selectedTipe = old('tipe_pelanggan', $customer?->tipe_pelanggan ?? 'umum');
    $previewName = old('nama_pelanggan', $customer?->nama_pelanggan) ?: 'Ibu Dewi Anggraini';
    $previewWa = old('nomor_whatsapp', $customer?->nomor_whatsapp) ?: '0878-3344-5566';
    $previewAlamat = old('alamat_pengiriman', $customer?->alamat_pengiriman) ?: 'Jl. Tebet Barat Dalam No. 19, Jakarta Selatan';
@endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="space-y-1">
        <a href="{{ route('customers.index') }}"
           class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Pelanggan</span>
        </a>
        <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
            {{ $isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}
        </h1>
        <p class="text-[14px] leading-[20px] text-[#475569]">
            {{ $isEdit
                ? 'Perbarui profil pembeli umum atau mitra reseller beserta nomor WhatsApp.'
                : 'Daftarkan pembeli umum atau mitra reseller untuk pencatatan transaksi lebih cepat.' }}
        </p>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('customers.index') }}"
           class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
            Batal
        </a>
        <button type="submit"
                form="customer-form"
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}</span>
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

<form id="customer-form"
      action="{{ $isEdit ? route('customers.update', $customer) : route('customers.store') }}"
      method="POST"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <input type="hidden" id="tipe_pelanggan" name="tipe_pelanggan" value="{{ $selectedTipe }}">

    <div class="lg:col-span-8 space-y-6">
        <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <h2 class="text-[16px] font-bold text-[#0F172A]">
                <span class="text-[#2563EB] mr-1.5">1.</span>Profil Pelanggan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_pelanggan" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Nama Pelanggan <span class="text-[#BA1A1A]">*</span>
                    </label>
                    <input id="nama_pelanggan"
                           type="text"
                           name="nama_pelanggan"
                           value="{{ old('nama_pelanggan', $customer?->nama_pelanggan) }}"
                           placeholder="Mis. Ibu Dewi Anggraini"
                           required
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>

                <div>
                    <label for="nomor_whatsapp" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                        Nomor WhatsApp
                    </label>
                    <input id="nomor_whatsapp"
                           type="text"
                           name="nomor_whatsapp"
                           value="{{ old('nomor_whatsapp', $customer?->nomor_whatsapp) }}"
                           placeholder="Mis. 0812-3456-7890"
                           class="h-12 w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-sm text-[#0F172A] tabular-nums placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                </div>
            </div>

            <div>
                <span class="block mb-2 text-[12px] font-semibold text-[#475569]">
                    Tipe Pelanggan <span class="text-[#BA1A1A]">*</span>
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ([
                        ['val' => 'umum', 'label' => 'Pembeli Umum', 'desc' => 'Menggunakan harga normal eceran', 'icon' => 'person'],
                        ['val' => 'reseller', 'label' => 'Mitra Reseller', 'desc' => 'Otomatis mendapat harga reseller', 'icon' => 'storefront'],
                    ] as $t)
                        <button type="button"
                                data-tipe-btn="{{ $t['val'] }}"
                                data-tipe-label="{{ $t['val'] === 'reseller' ? 'Reseller' : 'Umum' }}"
                                class="rounded-xl border-[1.5px] p-3.5 text-left flex items-start gap-3 transition-colors">
                            <span class="material-symbols-outlined text-[20px] mt-0.5 shrink-0" aria-hidden="true">{{ $t['icon'] }}</span>
                            <span>
                                <span class="block text-[13px] font-semibold">{{ $t['label'] }}</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">{{ $t['desc'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="alamat_pengiriman" class="block mb-1.5 text-[12px] font-semibold text-[#475569]">
                    Alamat Pengiriman <span class="text-[#94A3B8] font-normal">(Opsional)</span>
                </label>
                <textarea id="alamat_pengiriman"
                          name="alamat_pengiriman"
                          rows="3"
                          placeholder="Mis. Jl. Melati No. 14, Sukamaju (patokan depan masjid)"
                          class="w-full rounded-xl border-[1.5px] border-[#CBD5E1] bg-white px-3.5 py-3 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">{{ old('alamat_pengiriman', $customer?->alamat_pengiriman) }}</textarea>
            </div>
        </section>
    </div>

    <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Pratinjau di Tabel</span>

        <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <p id="cust-preview-name" class="text-[14px] font-bold text-[#0F172A] truncate">{{ $previewName }}</p>
                <span id="cust-preview-tipe" class="px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold shrink-0 capitalize">
                    {{ $selectedTipe }}
                </span>
            </div>
            <p id="cust-preview-wa" class="text-[12px] text-[#475569] tabular-nums">{{ $previewWa }}</p>
            <p id="cust-preview-alamat" class="text-[12px] text-[#64748B] leading-relaxed">{{ $previewAlamat }}</p>
        </div>
    </aside>
</form>

<script>
(() => {
    const $ = (id) => document.getElementById(id);
    const tipeInput = $('tipe_pelanggan');

    const syncTipe = () => {
        const val = tipeInput?.value || 'umum';
        document.querySelectorAll('[data-tipe-btn]').forEach((btn) => {
            const active = btn.getAttribute('data-tipe-btn') === val;
            btn.classList.toggle('border-[#2563EB]', active);
            btn.classList.toggle('bg-[#EFF6FF]', active);
            btn.classList.toggle('text-[#2563EB]', active);
            btn.classList.toggle('border-[#E2E8F0]', !active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-[#475569]', !active);
            if (active && $('cust-preview-tipe')) {
                $('cust-preview-tipe').textContent = btn.getAttribute('data-tipe-label');
            }
        });
    };

    document.querySelectorAll('[data-tipe-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (tipeInput) tipeInput.value = btn.getAttribute('data-tipe-btn');
            syncTipe();
        });
    });

    const syncPreview = () => {
        if ($('cust-preview-name')) $('cust-preview-name').textContent = $('nama_pelanggan')?.value.trim() || 'Ibu Dewi Anggraini';
        if ($('cust-preview-wa')) $('cust-preview-wa').textContent = $('nomor_whatsapp')?.value.trim() || '0878-3344-5566';
        if ($('cust-preview-alamat')) $('cust-preview-alamat').textContent = $('alamat_pengiriman')?.value.trim() || 'Jl. Tebet Barat Dalam No. 19, Jakarta Selatan';
    };
    ['nama_pelanggan', 'nomor_whatsapp', 'alamat_pengiriman'].forEach((id) => $(id)?.addEventListener('input', syncPreview));

    syncTipe();
})();
</script>
