@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Pelanggan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
            <a href="{{ route('customers.index') }}"
               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#64748B] hover:text-[#2563EB] transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Pelanggan</span>
            </a>
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Detail Pelanggan
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Informasi profil pembeli, tipe harga, kontak WhatsApp, dan alamat pengiriman.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('customers.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                Kembali
            </a>
            <a href="{{ route('customers.edit', $customer) }}"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                <span>Edit Pelanggan</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8">
            <section class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
                <h2 class="text-[16px] font-bold text-[#0F172A]">
                    <span class="text-[#2563EB] mr-1.5">1.</span>Profil Pelanggan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Nama Pelanggan</span>
                        <p class="mt-1 text-[16px] font-bold text-[#0F172A]">{{ $customer->nama_pelanggan }}</p>
                    </div>
                    <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Tipe Pelanggan</span>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold capitalize {{ $customer->tipe_pelanggan === 'reseller' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'bg-[#F1F5F9] text-[#475569]' }}">
                                {{ $customer->tipe_pelanggan === 'reseller' ? 'Mitra Reseller' : 'Pembeli Umum' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Nomor WhatsApp</span>
                    <p class="mt-1 text-[14px] font-semibold text-[#0F172A] tabular-nums">{{ $customer->nomor_whatsapp ?: '-' }}</p>
                </div>

                <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3.5">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Alamat Pengiriman</span>
                    <p class="mt-1 text-[14px] text-[#0F172A]">{{ $customer->alamat_pengiriman ?: '-' }}</p>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-4 lg:sticky lg:top-[88px] rounded-[20px] bg-white border border-[#E2E8F0] p-6 space-y-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">Aksi Cepat</span>
            @if ($customer->nomor_whatsapp)
                @php $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $customer->nomor_whatsapp)); @endphp
                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                   class="w-full h-11 rounded-xl border border-[#25D366]/40 bg-[#DCFCE7]/50 hover:bg-[#DCFCE7] text-[#14532D] text-[13px] font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                    <span>Chat via WhatsApp</span>
                </a>
            @endif

            <div class="pt-2 border-t border-[#E2E8F0]">
                <button type="button"
                        data-delete-url="{{ route('customers.destroy', $customer) }}"
                        data-delete-title="Hapus Pelanggan?"
                        data-delete-name="{{ $customer->nama_pelanggan }}"
                        data-delete-meta="{{ $customer->tipe_pelanggan === 'reseller' ? 'Mitra Reseller' : 'Pembeli Umum' }}"
                        class="w-full h-11 rounded-xl border border-[#BA1A1A]/25 bg-[#FFDAD6]/40 hover:bg-[#FFDAD6] text-[#93000A] text-[13px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                    <span>Hapus Pelanggan</span>
                </button>
            </div>
        </aside>
    </div>

    @include('partials.delete-modal')
@endsection
