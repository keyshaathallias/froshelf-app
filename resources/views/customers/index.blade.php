@extends('layouts.app')

@section('title', 'Pelanggan')
@section('page_title', 'Pelanggan')

@section('content')
    {{-- 1. Page Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Data Pelanggan
            </h1>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Kelola daftar pembeli umum dan mitra reseller Frozen Shelly.
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-[16px] bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-[14px] font-semibold transition-colors shrink-0 whitespace-nowrap shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
            <span>Tambah Pelanggan</span>
        </a>
    </div>

    {{-- 2. 3-Column KPI Summary Row (Squircle icon on right) --}}
    <section aria-label="Ringkasan pelanggan" class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6">
        {{-- Card 1: Total Pelanggan --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Total Pelanggan</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                    {{ number_format($totalPelanggan, 0, ',', '.') }}
                </span>
            </div>
            <span class="w-11 h-11 rounded-[12px] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">group</span>
            </span>
        </div>

        {{-- Card 2: Pembeli Umum --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Pembeli Umum</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                    {{ number_format($umumCount, 0, ',', '.') }}
                </span>
            </div>
            <span class="w-11 h-11 rounded-[12px] bg-[#F1F5F9] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#475569]" aria-hidden="true">person</span>
            </span>
        </div>

        {{-- Card 3: Mitra Reseller --}}
        <div class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex items-center justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="flex flex-col gap-1 min-w-0">
                <span class="text-[12px] font-semibold text-[#475569]">Mitra Reseller</span>
                <span class="text-[24px] leading-[32px] font-bold text-[#0F172A] tabular-nums">
                    {{ number_format($resellerCount, 0, ',', '.') }}
                </span>
            </div>
            <span class="w-11 h-11 rounded-[12px] bg-[#EEF2FF] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-[#4F46E5]" aria-hidden="true">storefront</span>
            </span>
        </div>
    </section>

    {{-- 3. Main Customers Table Card --}}
    <section aria-label="Tabel daftar pelanggan" class="rounded-[20px] bg-white border border-[#E2E8F0] p-6 flex flex-col gap-5 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        {{-- Integrated Filter Toolbar --}}
        <form method="GET" action="{{ route('customers.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            {{-- Left: Tipe Filter Pills --}}
            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter tipe pelanggan">
                @foreach ([
                    '' => 'Semua',
                    'umum' => 'Umum',
                    'reseller' => 'Reseller',
                ] as $val => $label)
                    @php
                        $isActive = (string) request('tipe', '') === $val;
                        $pillUrl = route('customers.index', array_filter([
                            'tipe' => $val !== '' ? $val : null,
                            'search' => request('search'),
                            'sort' => request('sort'),
                        ]));
                    @endphp
                    <a href="{{ $pillUrl }}"
                       class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold transition-colors {{ $isActive ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Right: Search + Sort --}}
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if (request('tipe'))
                    <input type="hidden" name="tipe" value="{{ request('tipe') }}">
                @endif
                <div class="relative min-w-[240px] flex-1 sm:w-72">
                    <span class="material-symbols-outlined text-[18px] text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, nomor WhatsApp, atau alamat..."
                           class="w-full pl-10 pr-4 py-2 rounded-full bg-[#F7F8FC] border border-[#E2E8F0] text-[13px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition-colors">
                </div>

                <select name="sort" aria-label="Urutkan pelanggan" onchange="this.form.submit()"
                        class="px-3.5 py-2 pr-8 rounded-full bg-[#F7F8FC] border border-[#E2E8F0] text-[12px] font-semibold text-[#0F172A] focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]">
                    <option value="az" @selected(request('sort', 'az') === 'az')>Urutkan: Nama A–Z</option>
                    <option value="za" @selected(request('sort') === 'za')>Urutkan: Nama Z–A</option>
                    <option value="newest" @selected(request('sort') === 'newest')>Terbaru</option>
                </select>
            </div>
        </form>

        {{-- Spacious SaaS Data Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0]">
                        <th scope="col" class="pb-3.5 pr-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Nama Pelanggan</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Tipe</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">WhatsApp</th>
                        <th scope="col" class="pb-3.5 px-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Alamat</th>
                        <th scope="col" class="pb-3.5 pl-3 text-[11px] font-semibold text-[#64748B] uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($customers as $cust)
                        @php
                            $words = preg_split('/\s+/', trim((string) $cust->nama_pelanggan)) ?: [];
                            $initials = strtoupper(mb_substr($words[0] ?? 'P', 0, 1) . mb_substr($words[1] ?? ($words[0] ?? 'L'), 0, 1));
                            $isReseller = $cust->tipe_pelanggan === 'reseller';
                            $avatarClass = $isReseller
                                ? 'bg-[#EFF6FF] text-[#2563EB]'
                                : 'bg-[#F1F5F9] text-[#475569]';
                            $tipeBadgeClass = $isReseller
                                ? 'bg-[#EFF6FF] text-[#2563EB]'
                                : 'bg-[#F1F5F9] text-[#475569]';

                            $waDigits = preg_replace('/[^0-9]/', '', (string) $cust->nomor_whatsapp);
                            if (str_starts_with($waDigits, '0')) {
                                $waDigits = '62' . substr($waDigits, 1);
                            }
                        @endphp
                        <tr class="hover:bg-[#F7F8FC]/70 transition-colors">
                            <td class="py-4 pr-3 align-middle whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-full flex items-center justify-center text-[12px] font-bold shrink-0 {{ $avatarClass }}">
                                        {{ $initials }}
                                    </span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">{{ $cust->nama_pelanggan }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold {{ $tipeBadgeClass }}">
                                    {{ $isReseller ? 'Reseller' : 'Umum' }}
                                </span>
                            </td>
                            <td class="py-4 px-3 align-middle whitespace-nowrap">
                                @if ($cust->nomor_whatsapp)
                                    <div class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0F172A] tabular-nums">
                                        <span>{{ $cust->nomor_whatsapp }}</span>
                                        <a href="https://wa.me/{{ $waDigits }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           title="Hubungi via WhatsApp"
                                           aria-label="WhatsApp {{ $cust->nama_pelanggan }}"
                                           class="w-6 h-6 rounded-[6px] bg-[#DCFCE7] text-[#15803D] flex items-center justify-center hover:bg-[#BBF7D0] transition-colors">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chat</span>
                                        </a>
                                    </div>
                                @else
                                    <span class="text-[13px] text-[#64748B]">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 align-middle text-[13px] text-[#475569] max-w-md truncate">
                                {{ $cust->alamat_pengiriman ?: '-' }}
                            </td>
                            <td class="py-4 pl-3 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('customers.show', $cust) }}"
                                       title="Lihat Detail"
                                       aria-label="Lihat {{ $cust->nama_pelanggan }}"
                                       class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                    </a>
                                    <a href="{{ route('customers.edit', $cust) }}"
                                       title="Ubah Pelanggan"
                                       aria-label="Ubah {{ $cust->nama_pelanggan }}"
                                       class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <button type="button"
                                            data-delete-url="{{ route('customers.destroy', $cust) }}"
                                            data-delete-title="Hapus Pelanggan?"
                                            data-delete-name="{{ $cust->nama_pelanggan }}"
                                            data-delete-meta="{{ $cust->tipe_pelanggan === 'reseller' ? 'Mitra Reseller' : 'Pembeli Umum' }}"
                                            title="Hapus Pelanggan"
                                            aria-label="Hapus {{ $cust->nama_pelanggan }}"
                                            class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#475569] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/50 transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-[#64748B]" aria-hidden="true">group</span>
                                    <span class="text-[14px] font-semibold text-[#0F172A]">Belum ada data pelanggan</span>
                                    <span class="text-[13px] text-[#475569]">Klik "+ Tambah Pelanggan" atau ubah kata kunci pencarian.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Clean Pagination Footer --}}
        @if ($customers->total() > 0)
            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <span class="text-[12px] text-[#475569] tabular-nums">
                    Menampilkan {{ $customers->firstItem() }}–{{ $customers->lastItem() }} dari {{ $customers->total() }} pelanggan
                </span>
                <div>
                    {{ $customers->links() }}
                </div>
            </div>
        @endif
    </section>

    @include('partials.delete-modal')
@endsection
