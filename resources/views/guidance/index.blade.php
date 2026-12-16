@extends('layouts.app')

@section('title', 'Panduan Pakai')
@section('page_title', 'Panduan Pakai')

@section('content')
    {{-- 1. Header + Pill Role Switcher --}}
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="max-w-2xl">
            <h1 class="text-[24px] leading-[32px] tracking-[-0.015em] font-bold text-[#0F172A]">
                Panduan Pakai FroShelf
            </h1>
            <p class="mt-1 text-[14px] leading-[20px] text-[#475569]">
                Langkah singkat operasional harian untuk mencatat transaksi, pesanan WhatsApp, dan cek stok freezer.
            </p>
        </div>

        <div class="inline-flex self-start rounded-full border border-[#E2E8F0] bg-white p-1 text-[12px] font-semibold sm:self-auto shadow-xs"
             role="tablist"
             aria-label="Pilih peran panduan">
            <button type="button"
                    role="tab"
                    data-guidance-tab="staf"
                    aria-selected="{{ $activeTab === 'staf' ? 'true' : 'false' }}"
                    class="rounded-full px-4 py-2 transition-colors {{ $activeTab === 'staf' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:text-[#0F172A]' }}">
                Panduan Staf / Kasir
            </button>
            <button type="button"
                    role="tab"
                    data-guidance-tab="pemilik"
                    aria-selected="{{ $activeTab === 'pemilik' ? 'true' : 'false' }}"
                    class="rounded-full px-4 py-2 transition-colors {{ $activeTab === 'pemilik' ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:text-[#0F172A]' }}">
                Panduan Pemilik
            </button>
        </div>
    </section>

    {{-- 2. PANEL 1: STAF / KASIR (2x2 Grid) --}}
    <section data-guidance-panel="staf" class="{{ $activeTab === 'staf' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Card 01 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">01</span>
                    <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">point_of_sale</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Mencatat Pembeli Datang ke Toko</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Buka menu <strong class="font-semibold text-[#0F172A]">Kasir &amp; Transaksi</strong> lalu pilih kanal <strong class="font-semibold text-[#0F172A]">Toko</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Pilih tipe harga (<strong class="font-semibold text-[#0F172A]">Normal</strong> atau <strong class="font-semibold text-[#0F172A]">Reseller</strong>) dan masukkan produk beserta jumlahnya.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Pilih metode bayar (<strong class="font-semibold text-[#0F172A]">Tunai / Transfer / QRIS</strong>) lalu simpan — stok terpotong otomatis.</span>
                    </li>
                </ul>
            </div>
            <div class="pt-1">
                <a href="{{ route('transactions.index') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                    Buka Kasir &amp; Transaksi →
                </a>
            </div>
        </div>

        {{-- Card 02 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">02</span>
                    <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">chat</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Memproses Pesanan WhatsApp</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Catat pesanan masuk dari WhatsApp (<strong class="font-semibold text-[#0F172A]">Ambil di Toko</strong> atau <strong class="font-semibold text-[#0F172A]">GoSend</strong> + ongkir).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Geser status pesanan bertahap langsung di daftar transaksi:</span>
                    </li>
                </ul>
                <div class="flex flex-wrap items-center gap-1.5 text-[12px] font-semibold text-[#475569]">
                    <span class="rounded-[8px] border border-[#E2E8F0] bg-[#F7F8FC] px-2.5 py-1">Menunggu</span>
                    <span class="text-[#94A3B8]" aria-hidden="true">→</span>
                    <span class="rounded-[8px] border border-[#E2E8F0] bg-[#F7F8FC] px-2.5 py-1">Diproses</span>
                    <span class="text-[#94A3B8]" aria-hidden="true">→</span>
                    <span class="rounded-[8px] border border-[#E2E8F0] bg-[#F7F8FC] px-2.5 py-1">Siap / GoSend</span>
                    <span class="text-[#94A3B8]" aria-hidden="true">→</span>
                    <span class="rounded-[8px] border border-[#BFDBFE] bg-[#EFF6FF] px-2.5 py-1 text-[#2563EB]">Selesai</span>
                </div>
            </div>
            <div class="pt-1">
                <a href="{{ route('transactions.index') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                    Lihat Antrean Pesanan →
                </a>
            </div>
        </div>

        {{-- Card 03 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">03</span>
                    <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">ac_unit</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Cek Stok &amp; Lokasi Freezer</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span><strong class="font-semibold text-[#0F172A]">Freezer 1:</strong> Nugget, sosis, dan produk terlaris harian.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0284C7]"></span>
                        <span><strong class="font-semibold text-[#0F172A]">Freezer 2:</strong> Bakso, olahan ikan, dan kentang beku.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#D97706]"></span>
                        <span><strong class="font-semibold text-[#0F172A]">Gudang Kering:</strong> Saus, mayones, bumbu, dan kemasan.</span>
                    </li>
                </ul>
            </div>
            <div class="pt-1">
                <a href="{{ route('products.index') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                    Cek Daftar Produk →
                </a>
            </div>
        </div>

        {{-- Card 04 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#DCFCE7] text-[12px] font-bold text-[#059669] tabular-nums">04</span>
                    <span class="material-symbols-outlined text-[20px] text-[#059669]" aria-hidden="true">verified_user</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Jika Muncul Pesan Stok Kurang</h2>
                <div class="space-y-2.5">
                    <div class="rounded-[12px] border border-[#E2E8F0] bg-[#F7F8FC] p-3.5">
                        <p class="text-[13px] font-semibold text-[#2563EB]">Stok Tidak Cukup</p>
                        <p class="mt-0.5 text-[12px] leading-[18px] text-[#475569]">Cek fisik freezer, lalu lapor Ibu Shelly jika stok baru masuk belum diinput.</p>
                    </div>
                    <div class="rounded-[12px] border border-[#E2E8F0] bg-[#F7F8FC] p-3.5">
                        <p class="text-[13px] font-semibold text-[#0F172A]">Uang Tunai Kurang</p>
                        <p class="mt-0.5 text-[12px] leading-[18px] text-[#475569]">Pastikan nominal uang diterima minimal sama dengan total tagihan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PANEL 2: PEMILIK TOKO (2x2 Grid) --}}
    <section data-guidance-panel="pemilik" class="{{ $activeTab === 'pemilik' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Card 01 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">01</span>
                    <span class="material-symbols-outlined text-[20px] text-[#2563EB]" aria-hidden="true">dashboard</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Membaca Dashboard &amp; Peringatan Harian</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Cek total omzet harian serta grafik tren penjualan 7 hari terakhir secara sekilas.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Pantau tabel <strong class="font-semibold text-[#0F172A]">Stok Menipis</strong> agar produk terlaris segera di-restock sebelum habis.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Prioritaskan <strong class="font-semibold text-[#0F172A]">Produk Mendekati Expired (&le; 30 hari)</strong> untuk promo atau rotasi etalase.</span>
                    </li>
                </ul>
            </div>
            @if (auth()->user()?->isPemilik())
                <div class="pt-1">
                    <a href="{{ route('dashboard') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                        Buka Dashboard →
                    </a>
                </div>
            @endif
        </div>

        {{-- Card 02 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">02</span>
                    <span class="material-symbols-outlined text-[20px] text-[#0284C7]" aria-hidden="true">inventory_2</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Mengatur Harga Normal, Reseller &amp; Stok</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Tambahkan SKU produk beserta lokasi simpan: <strong class="font-semibold text-[#0F172A]">Freezer 1</strong>, <strong class="font-semibold text-[#0F172A]">Freezer 2</strong>, atau <strong class="font-semibold text-[#0F172A]">Gudang Kering</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Isi <strong class="font-semibold text-[#0F172A]">Harga Normal</strong> untuk pembeli eceran dan <strong class="font-semibold text-[#0F172A]">Harga Reseller</strong> untuk mitra warung.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Atur <strong class="font-semibold text-[#0F172A]">Stok Minimum</strong> di setiap produk supaya peringatan otomatis muncul saat stok turun.</span>
                    </li>
                </ul>
            </div>
            <div class="pt-1">
                <a href="{{ route('products.index') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                    Kelola Produk &amp; Stok →
                </a>
            </div>
        </div>

        {{-- Card 03 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-[12px] font-bold text-[#2563EB] tabular-nums">03</span>
                    <span class="material-symbols-outlined text-[20px] text-[#4F46E5]" aria-hidden="true">description</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Mengunduh Laporan CSV &amp; PDF</h2>
                <ul class="space-y-2.5 text-[13px] leading-[20px] text-[#475569]">
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Buka halaman <strong class="font-semibold text-[#0F172A]">Rekap Laporan</strong> (khusus Pemilik) untuk cek ringkasan omzet berkala.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Pilih rentang tanggal, kanal (<strong class="font-semibold text-[#0F172A]">Toko / WhatsApp</strong>), serta metode bayar yang ingin diperiksa.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                        <span>Klik <strong class="font-semibold text-[#0F172A]">Export CSV</strong> atau <strong class="font-semibold text-[#0F172A]">Export PDF</strong> untuk arsip pembukuan &amp; cocokkan uang fisik laci kasir.</span>
                    </li>
                </ul>
            </div>
            @if (auth()->user()?->isPemilik())
                <div class="pt-1">
                    <a href="{{ route('reports.index') }}" class="text-[13px] font-semibold text-[#2563EB] hover:underline">
                        Buka Rekap Laporan →
                    </a>
                </div>
            @endif
        </div>

        {{-- Card 04 --}}
        <div class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between gap-4 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#DCFCE7] text-[12px] font-bold text-[#059669] tabular-nums">04</span>
                    <span class="material-symbols-outlined text-[20px] text-[#059669]" aria-hidden="true">verified_user</span>
                </div>
                <h2 class="text-[16px] font-bold text-[#0F172A]">Pembagian Hak Akses Pemilik &amp; Staf</h2>
                <div class="space-y-2.5">
                    <div class="rounded-[12px] border border-[#E2E8F0] bg-[#EFF6FF]/60 p-3.5">
                        <p class="text-[13px] font-semibold text-[#2563EB]">Pemilik</p>
                        <p class="mt-0.5 text-[12px] leading-[18px] text-[#475569]">Akses penuh Dashboard omzet, Rekap Laporan, Data Toko, dan Kasir.</p>
                    </div>
                    <div class="rounded-[12px] border border-[#E2E8F0] bg-[#F7F8FC] p-3.5">
                        <p class="text-[13px] font-semibold text-[#0F172A]">Staf / Kasir</p>
                        <p class="mt-0.5 text-[12px] leading-[18px] text-[#475569]">Fokus Kasir &amp; Transaksi, cek Produk &amp; Lokasi Freezer, dan Panduan. Akses omzet/laporan diblokir otomatis (403).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Full-Width FAQ Accordion --}}
    <section class="rounded-[20px] border border-[#E2E8F0] bg-white p-6 shadow-[0_4px_20px_-2px_rgba(30,58,138,0.05)]">
        <h2 class="text-[18px] font-bold text-[#0F172A]">Pertanyaan yang Sering Ditanyakan</h2>

        @php
            $faqs = [
                [
                    'q' => 'Bagaimana jika lupa cara pakai saat sedang ramai melayani pembeli?',
                    'a' => 'Klik tombol ? Panduan Cepat di pojok kanan atas bar navigasi. Panel panduan ringkas akan muncul langsung di sisi kanan layar tanpa menutup halaman kasir atau transaksi yang sedang Anda buka.',
                ],
                [
                    'q' => 'Apakah stok freezer harus dikurangi manual setelah pembeli membayar?',
                    'a' => 'Tidak perlu. Setiap kali transaksi berhasil disimpan di menu Kasir & Transaksi, FroShelf langsung mengurangi sisa stok produk secara otomatis.',
                ],
                [
                    'q' => 'Kenapa akun Staf tidak bisa membuka Dashboard atau Rekap Laporan?',
                    'a' => 'Demi keamanan data keuangan dan rekap omzet Frozen Shelly, halaman Dashboard dan Rekap Laporan hanya dapat dibuka oleh akun Pemilik.',
                ],
                [
                    'q' => 'Apakah FroShelf nyaman dibuka lewat HP saat cek barang di freezer?',
                    'a' => 'Ya. Di layar HP (sampai lebar 360px), tersedia menu navigasi bawah sehingga Anda cukup menekan tab dengan satu jempol.',
                ],
            ];
        @endphp

        <div class="mt-4 divide-y divide-[#F1F5F9]">
            @foreach ($faqs as $idx => $faq)
                <div class="py-3.5 first:pt-1 last:pb-0">
                    <button type="button"
                            data-faq-trigger
                            aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-controls="faq-answer-{{ $idx }}"
                            class="flex w-full items-center justify-between gap-4 py-1 text-left text-[14px] font-semibold text-[#0F172A] hover:text-[#2563EB] transition-colors">
                        <span>{{ $faq['q'] }}</span>
                        <span data-faq-icon class="material-symbols-outlined text-[18px] text-[#64748B] shrink-0 transition-transform duration-150 {{ $idx === 0 ? 'rotate-180' : '' }}" aria-hidden="true">expand_more</span>
                    </button>
                    <div id="faq-answer-{{ $idx }}"
                         class="{{ $idx === 0 ? '' : 'hidden' }} pt-2 pr-6 text-[13px] leading-[20px] text-[#475569]">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
