<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja — Halaman Checkout | Frozen Shelly</title>
    <link rel="icon" type="image/png" href="{{ asset('images/storefront/logo_snowflake.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-[#F7F8FC] text-[#0F172A] font-sans antialiased selection:bg-[#DBEAFE] selection:text-[#2563EB]">
    <div class="min-h-screen flex flex-col">

        {{-- 1. Top Navbar (Shared Floating Pill Shell with Active Keranjang Pill) --}}
        @include('customer.partials.navbar', ['activePage' => 'checkout'])

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <div class="max-w-7xl mx-auto flex flex-col gap-8 sm:gap-10">

                {{-- Page Title & Breadcrumb --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 pb-6 border-b border-[#CBD5E1]">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2 text-sm text-[#475569]">
                            <a href="{{ route('customer.order') }}" class="hover:text-[#2563EB] transition-colors font-medium">Katalog Produk</a>
                            <svg class="w-4 h-4 text-[#64748B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                            <span class="text-[#2563EB] font-semibold">Keranjang &amp; Checkout</span>
                        </div>
                        <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-[#0F172A]">
                            Keranjang Belanja &amp; Checkout
                        </h1>
                        <p class="text-sm text-[#475569] max-w-2xl">
                            Periksa pesanan, lengkapi data pengambilan atau pengiriman, lalu pilih metode pembayaran.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="rounded-xl bg-[#FFDAD6] px-4 py-3 text-sm text-[#93000A]" role="alert">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 2-Column Checkout Form Grid --}}
                <form id="checkout-form" method="POST" action="{{ route('customer.order.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                    @csrf
                    <div id="checkout-items-hidden" class="hidden"></div>

                    {{-- Left Column: Cart Items + Customer & Delivery Form (Stacked Vertically) --}}
                    <div class="lg:col-span-7 flex flex-col gap-8">

                        {{-- Card 1: Daftar Produk di Keranjang --}}
                        <section aria-labelledby="cart-section-title" class="bg-white rounded-xl border border-[#CBD5E1] shadow-sm overflow-hidden">
                            <div class="px-5 sm:px-7 py-5 border-b border-[#CBD5E1] flex items-center justify-between gap-3 bg-[#F1F5F9]">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <svg class="w-5 h-5 text-[#2563EB] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                    </svg>
                                    <h2 id="cart-section-title" class="text-lg font-bold text-[#0F172A] whitespace-nowrap">Daftar Pesanan</h2>
                                    <span id="checkout-item-count" class="hidden sm:inline-flex px-3 py-1 rounded-full bg-[#EFF6FF] text-[#2563EB] text-xs font-semibold tabular-nums whitespace-nowrap">0 produk</span>
                                </div>
                                <a href="{{ route('customer.order') }}#katalog" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2563EB] hover:underline shrink-0 whitespace-nowrap">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    <span>Tambah Produk</span>
                                </a>
                            </div>

                            <div id="checkout-items-container" class="divide-y divide-[#CBD5E1]"></div>

                            {{-- Reseller Info Banner inside Cart --}}
                            <div class="px-5 sm:px-7 py-4 bg-[#EFF6FF] border-t border-[#CBD5E1] flex items-center gap-3 text-sm text-[#0F172A]">
                                <svg class="w-5 h-5 text-[#2563EB] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                                <span>Masukkan <strong>Nomor WhatsApp Reseller</strong> terdaftar di form pemesan untuk otomatis mendapatkan <strong>Harga Reseller</strong> lebih hemat!</span>
                            </div>
                        </section>

                        {{-- Card 2: Data Pemesan & Metode Pengambilan --}}
                        <section aria-labelledby="customer-section-title" class="bg-white rounded-xl border border-[#CBD5E1] shadow-sm overflow-hidden">
                            <div class="px-5 sm:px-7 py-5 border-b border-[#CBD5E1] flex items-center justify-between gap-2.5 bg-[#F1F5F9]">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 text-[#2563EB] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <h2 id="customer-section-title" class="text-lg font-bold text-[#0F172A]">Data Pemesan &amp; Pengiriman</h2>
                                </div>
                                <span id="reseller-status-badge" class="hidden rounded-full bg-[#2563EB] px-3 py-1 text-xs font-bold text-white">
                                    Harga Reseller Aktif
                                </span>
                            </div>

                            <div class="p-6 sm:p-7 flex flex-col gap-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="flex flex-col gap-2">
                                        <label for="checkout-name" class="text-sm font-semibold text-[#0F172A]">Nama Pemesan <span class="text-[#BA1A1A]">*</span></label>
                                        <input id="checkout-name"
                                               name="nama_pemesan"
                                               type="text"
                                               required
                                               value="{{ old('nama_pemesan') }}"
                                               placeholder="Contoh: Ibu Rina / Warung Berkah"
                                               class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="checkout-phone" class="text-sm font-semibold text-[#0F172A]">Nomor WhatsApp Aktif <span class="text-[#BA1A1A]">*</span></label>
                                        <input id="checkout-phone"
                                               name="nomor_wa"
                                               type="tel"
                                               required
                                               value="{{ old('nomor_wa') }}"
                                               placeholder="08xxxxxxxxxx"
                                               class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] placeholder:text-[#64748B] tabular-nums focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                                    </div>
                                </div>

                                {{-- Metode Pengambilan --}}
                                <div class="flex flex-col gap-2.5">
                                    <span class="text-sm font-semibold text-[#0F172A]">Metode Pengambilan</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <label class="delivery-option relative flex items-start gap-3.5 p-5 rounded-xl border-2 border-[#2563EB] bg-[#EFF6FF] cursor-pointer transition-colors">
                                            <input type="radio" name="metode_pengiriman" value="ambil" @checked(old('metode_pengiriman', 'ambil') === 'ambil') class="mt-1 text-[#2563EB] focus:ring-[#2563EB]">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-base font-semibold text-[#0F172A]">Ambil di Toko</span>
                                                <span class="text-xs sm:text-sm text-[#475569]">Jl. Raya Kemang Selatan No. 48 • Siap ±15 menit</span>
                                            </div>
                                        </label>
                                        <label class="delivery-option relative flex items-start gap-3.5 p-5 rounded-xl border border-[#CBD5E1] bg-white cursor-pointer hover:border-[#2563EB] transition-colors">
                                            <input type="radio" name="metode_pengiriman" value="gosend" @checked(old('metode_pengiriman') === 'gosend') class="mt-1 text-[#2563EB] focus:ring-[#2563EB]">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-base font-semibold text-[#0F172A]">Kirim GoSend / Kurir</span>
                                                <span class="text-xs sm:text-sm text-[#475569]">Maks. 10 km (jaga produk tetap beku) • Ongkir bayar ke driver</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                {{-- Alamat Pengiriman (Conditional for GoSend) --}}
                                <div id="checkout-address-wrap" class="hidden flex-col gap-4 rounded-xl bg-[#EFF6FF] p-4">
                                    <input type="hidden" id="checkout-lat" name="latitude" value="{{ old('latitude') }}">
                                    <input type="hidden" id="checkout-lng" name="longitude" value="{{ old('longitude') }}">

                                    {{-- Pilih Titik Lokasi & Cek Jarak (Maks 10 km) --}}
                                    <div class="flex flex-col gap-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-sm font-semibold text-[#0F172A]">Titik Lokasi Pengiriman (Maks. 10 km)</span>
                                            <button type="button"
                                                    id="use-gps-btn"
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#2563EB] hover:bg-[#1D4ED8] px-3 py-1.5 text-xs font-semibold text-white transition-colors">
                                                <span>Gunakan Lokasi Saya (GPS)</span>
                                            </button>
                                        </div>
                                        <p class="text-xs text-[#475569]">Klik pada peta atau geser pin untuk menentukan alamat kirim. Area lingkaran biru adalah jangkauan maksimal 10 km dari toko Kemang Selatan.</p>
                                        <div id="delivery-map" class="h-56 w-full rounded-xl border border-[#CBD5E1] bg-white z-0"></div>
                                        <div id="distance-status-box" class="hidden rounded-xl px-3.5 py-2.5 text-xs font-semibold"></div>
                                    </div>

                                    <div class="flex flex-col gap-2">
                                        <label for="checkout-address" class="text-sm font-semibold text-[#0F172A]">Alamat Lengkap Pengiriman <span class="text-[#BA1A1A]">*</span></label>
                                        <textarea id="checkout-address"
                                                  name="alamat_pengiriman"
                                                  rows="2"
                                                  placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                                                  class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">{{ old('alamat_pengiriman') }}</textarea>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="checkout-patokan" class="text-sm font-semibold text-[#0F172A]">Patokan Lokasi <span class="text-[#BA1A1A]">*</span></label>
                                        <input id="checkout-patokan"
                                               name="patokan"
                                               type="text"
                                               value="{{ old('patokan') }}"
                                               placeholder="Contoh: Pagar biru depan mushola"
                                               class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">
                                    </div>
                                </div>

                                {{-- Catatan Tambahan --}}
                                <div class="flex flex-col gap-2">
                                    <label for="checkout-notes" class="text-sm font-semibold text-[#0F172A]">Catatan Tambahan (Opsional)</label>
                                    <textarea id="checkout-notes"
                                              name="catatan"
                                              rows="2"
                                              placeholder="Contoh: Tolong siapkan sebelum jam 4 sore, tambahkan ice pack."
                                              class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20 focus:outline-none">{{ old('catatan') }}</textarea>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Right Column: Sticky Order Summary & WhatsApp Format --}}
                    <div class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col gap-6">
                        <section aria-labelledby="summary-section-title" class="bg-white rounded-xl border border-[#CBD5E1] shadow-sm overflow-hidden">
                            <div class="px-5 sm:px-7 py-5 border-b border-[#CBD5E1] flex items-center gap-2.5 bg-[#F1F5F9]">
                                <svg class="w-5 h-5 text-[#2563EB] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <h2 id="summary-section-title" class="text-lg font-bold text-[#0F172A]">Ringkasan Pembayaran</h2>
                            </div>

                            <div class="p-6 sm:p-7 flex flex-col gap-6">
                                {{-- Cost Breakdown --}}
                                <div class="flex flex-col gap-3.5 text-sm">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[#475569]">Subtotal Produk (<span id="summary-qty-total" class="tabular-nums">0</span> pack)</span>
                                        <span id="summary-subtotal" class="font-semibold text-[#0F172A] tabular-nums">Rp 0</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[#475569]">PPN (11%)</span>
                                        <span id="summary-tax" class="font-semibold text-[#0F172A] tabular-nums">Rp 0</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[#475569]">Pengambilan / Kurir</span>
                                        <span id="summary-shipping" class="font-semibold text-[#2563EB]">Ambil di Toko (Gratis)</span>
                                    </div>
                                    <div class="pt-4 border-t border-[#CBD5E1] flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-base font-semibold text-[#0F172A] whitespace-nowrap">Total Pembayaran</span>
                                        <span id="summary-grand-total" class="text-2xl sm:text-[32px] font-extrabold text-[#2563EB] tabular-nums whitespace-nowrap shrink-0">Rp 0</span>
                                    </div>
                                </div>

                                {{-- Metode Pembayaran --}}
                                <div class="flex flex-col gap-2.5">
                                    <span class="text-sm font-semibold text-[#0F172A]">Metode Pembayaran</span>
                                    <div class="grid grid-cols-3 gap-2.5">
                                        @foreach ([
                                            ['val' => 'qris', 'label' => 'QRIS'],
                                            ['val' => 'transfer', 'label' => 'Transfer'],
                                            ['val' => 'tunai', 'label' => 'Di Toko'],
                                        ] as $pay)
                                            <label class="payment-option flex items-center justify-center text-center px-3 py-2.5 rounded-xl border border-[#CBD5E1] bg-white cursor-pointer text-xs sm:text-sm font-semibold text-[#0F172A] transition-colors">
                                                <input type="radio" name="metode_bayar" value="{{ $pay['val'] }}" @checked(old('metode_bayar', 'qris') === $pay['val']) class="sr-only">
                                                <span>{{ $pay['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    {{-- Info QRIS --}}
                                    <div id="checkout-qris-info" class="rounded-xl bg-[#EFF6FF] p-3.5 text-xs text-[#1E3A8A]">
                                        QR Code <strong>QRIS Shelly Frozen</strong> akan langsung tampil setelah klik <strong>Buat Pesanan Sekarang</strong> untuk Anda scan.
                                    </div>

                                    {{-- Pilih Bank Tujuan (Conditional Transfer) --}}
                                    <div id="checkout-bank-wrap" class="hidden flex-col gap-2">
                                        <span class="text-xs font-semibold text-[#475569]">Pilih Bank Tujuan Transfer</span>
                                        <div class="grid grid-cols-1 gap-2">
                                            @foreach (\App\Models\Transaction::BANK_ACCOUNTS as $code => $bank)
                                                <label class="bank-option flex items-center justify-between gap-3 p-3 rounded-xl border border-[#CBD5E1] bg-white cursor-pointer transition-colors">
                                                    <input type="radio" name="bank_tujuan" value="{{ $code }}" @checked(old('bank_tujuan', 'BCA') === $code) class="sr-only">
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold text-white shrink-0" style="background-color: {{ $bank['color'] }}">{{ $code }}</span>
                                                        <div class="min-w-0">
                                                            <span class="block text-xs font-bold text-[#0F172A]">{{ $bank['name'] }}</span>
                                                            <span class="block text-[11px] text-[#64748B] tabular-nums">{{ $bank['rekening'] }} · a.n. {{ $bank['holder'] }}</span>
                                                        </div>
                                                    </div>
                                                    <span class="bank-check text-xs font-bold text-[#2563EB] hidden">Dipilih</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Info Tunai --}}
                                    <div id="checkout-tunai-info" class="hidden rounded-xl border border-[#CBD5E1] bg-[#F1F5F9] p-3.5 text-xs text-[#475569]">
                                        Siapkan uang pas atau bayar langsung di kasir saat mengambil pesanan di toko.
                                    </div>
                                </div>

                                {{-- Primary Submit CTA --}}
                                <div class="flex flex-col gap-2.5 pt-1">
                                    <button id="checkout-submit-btn"
                                            type="submit"
                                            class="w-full min-h-[54px] inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] font-semibold text-sm transition-colors shadow-sm disabled:opacity-45 disabled:cursor-not-allowed">
                                        <span id="checkout-submit-label">Bayar Sekarang</span>
                                    </button>
                                    <p class="text-xs text-[#475569] text-center">
                                        Stok langsung diamankan selama 2 jam. Untuk QRIS / Transfer Bank, jendela pembayaran Midtrans akan langsung terbuka otomatis.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>
                </form>
            </div>
        </main>

        {{-- Full Storefront Footer --}}
        @include('customer.partials.footer', ['activePage' => 'checkout', 'categories' => $categories])
    </div>

    <script>
    (() => {
        const products = @json($productMap);
        const checkResellerUrl = @json(route('customer.order.check_reseller'));
        const estimateShippingUrl = @json(route('customer.order.estimate_shipping'));
        const catalogUrl = @json(route('customer.order')) + '#katalog';
        const storeWaNumber = '6281288904410';
        const CART_STORAGE_KEY = 'froshelf_cart';

        const $ = (id) => document.getElementById(id);
        const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

        let isReseller = false;
        const cart = new Map();

        function loadCart() {
            try {
                const raw = localStorage.getItem(CART_STORAGE_KEY);
                if (raw) {
                    const parsed = JSON.parse(raw);
                    Object.entries(parsed || {}).forEach(([id, qty]) => {
                        const q = parseInt(qty, 10) || 0;
                        if (products[id] && products[id].stok > 0 && q > 0) {
                            cart.set(String(id), Math.min(q, products[id].stok));
                        }
                    });
                }
            } catch (_) {}
        }

        function saveCart() {
            try {
                const obj = {};
                cart.forEach((qty, id) => {
                    if (qty > 0) obj[id] = qty;
                });
                localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(obj));
            } catch (_) {}
        }

        const unitPrice = (id) => {
            const p = products[id];
            if (!p) return 0;
            return isReseller ? p.reseller : p.normal;
        };

        function getDeliveryMethod() {
            return document.querySelector('input[name="metode_pengiriman"]:checked')?.value || 'ambil';
        }

        function buildWhatsAppMessage() {
            const name = ($('checkout-name')?.value || '').trim() || 'Pelanggan';
            const phone = ($('checkout-phone')?.value || '').trim() || '-';
            const methodVal = getDeliveryMethod();
            const methodLabel = methodVal === 'gosend' ? 'Kirim GoSend / Kurir' : 'Ambil di Toko';
            const address = ($('checkout-address')?.value || '').trim();
            const landmark = ($('checkout-patokan')?.value || '').trim();
            const notes = ($('checkout-notes')?.value || '').trim();

            let total = 0;
            const lines = [];
            cart.forEach((qty, id) => {
                const p = products[id];
                if (!p) return;
                const sub = unitPrice(id) * qty;
                total += sub;
                lines.push(`- ${p.nama} (${qty}x ${isReseller ? 'Reseller' : 'Eceran'}) = ${rp(sub)}`);
            });

            const msgLines = [
                'Halo Frozen Shelly, saya mau pesan:',
                '',
                ...(lines.length ? lines : ['- (Keranjang masih kosong)']),
                '',
                `Total: ${rp(total)}`,
                `Nama: ${name}`,
                `No. WA: ${phone}`,
                `Metode: ${methodLabel}`,
            ];

            if (methodVal === 'gosend' && address) {
                msgLines.push(`Alamat: ${address}${landmark ? ' (Patokan: ' + landmark + ')' : ''}`);
            }
            if (notes) {
                msgLines.push(`Catatan: ${notes}`);
            }

            return msgLines.join('\n');
        }

        function renderCheckout() {
            const container = $('checkout-items-container');
            const waBtn = $('checkout-send-wa-btn');

            container.innerHTML = '';

            let totalPacks = 0;
            let grandTotal = 0;

            if (cart.size === 0) {
                container.innerHTML = `
                    <div class="p-10 text-center flex flex-col items-center gap-4">
                        <svg class="w-10 h-10 text-[#64748B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                        </svg>
                        <p class="text-sm text-[#475569]">Keranjang belanja masih kosong.</p>
                        <a href="${catalogUrl}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-sm font-semibold transition-colors">Lihat Katalog</a>
                    </div>
                `;
            } else {
                cart.forEach((qty, id) => {
                    const p = products[id];
                    if (!p) return;

                    const unit = unitPrice(id);
                    const sub = unit * qty;
                    totalPacks += qty;
                    grandTotal += sub;

                    const row = document.createElement('div');
                    row.className = 'p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5';
                    row.innerHTML = `
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="${p.image}" alt="" class="w-20 h-20 rounded-xl object-cover bg-[#F1F5F9] shrink-0 border border-[#CBD5E1]">
                            <div class="min-w-0 flex flex-col gap-1">
                                <h3 class="text-base font-semibold text-[#0F172A] truncate"></h3>
                                <p class="text-xs sm:text-sm text-[#475569]">${p.sku} • ${p.lokasi} • Stok: ${p.stok}</p>
                                <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                    <span class="text-sm font-semibold text-[#2563EB] tabular-nums">${rp(unit)} / pack</span>
                                    <span class="px-2.5 py-0.5 rounded-full ${isReseller ? 'bg-[#2563EB] text-white' : 'bg-[#EFF6FF] text-[#2563EB]'} text-xs font-semibold">${isReseller ? 'Harga Reseller' : 'Harga Eceran'}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0 pt-3 sm:pt-0 border-t sm:border-t-0 border-[#CBD5E1]/70">
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#CBD5E1] bg-white p-1.5 shrink-0">
                                <button type="button" data-qty-action="minus" data-id="${id}" aria-label="Kurangi jumlah" class="w-8 h-8 rounded-full bg-[#DBEAFE] text-[#1E3A8A] hover:bg-[#BFDBFE] flex items-center justify-center font-bold text-base transition-colors">-</button>
                                <span class="w-7 text-center font-semibold text-sm text-[#0F172A] tabular-nums">${qty}</span>
                                <button type="button" data-qty-action="plus" data-id="${id}" aria-label="Tambah jumlah" ${qty >= p.stok ? 'disabled' : ''} class="w-8 h-8 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] flex items-center justify-center font-bold text-base transition-colors disabled:opacity-40">+</button>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-base sm:text-lg font-bold text-[#0F172A] tabular-nums whitespace-nowrap">${rp(sub)}</span>
                                <button type="button" data-qty-action="remove" data-id="${id}" aria-label="Hapus item" class="w-9 h-9 rounded-full flex items-center justify-center text-[#475569] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/60 transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                    row.querySelector('h3').textContent = p.nama;
                    row.querySelector('img').alt = p.nama;
                    container.appendChild(row);
                });
            }

            const submitBtn = $('checkout-submit-btn');
            const hiddenBox = $('checkout-items-hidden');
            if (hiddenBox) {
                hiddenBox.innerHTML = '';
                let idx = 0;
                cart.forEach((qty, id) => {
                    if (!products[id]) return;
                    hiddenBox.insertAdjacentHTML(
                        'beforeend',
                        `<input type="hidden" name="items[${idx}][product_id]" value="${id}"><input type="hidden" name="items[${idx}][qty]" value="${qty}">`
                    );
                    idx++;
                });
            }

            const isGosend = getDeliveryMethod() === 'gosend';
            const hasCoords = window.__froshelfDistanceKm !== null;
            const outOfRange = isGosend && hasCoords && window.__froshelfDistanceKm > MAX_KM;
            const missingPin = isGosend && !hasCoords;

            const taxAmount = Math.round(grandTotal * 0.11);
            const finalTotal = grandTotal + taxAmount;

            $('header-cart-badge').textContent = String(totalPacks);
            $('checkout-item-count').textContent = `${cart.size} produk`;
            $('summary-qty-total').textContent = String(totalPacks);
            $('summary-subtotal').textContent = rp(grandTotal);
            if ($('summary-tax')) $('summary-tax').textContent = rp(taxAmount);
            $('summary-grand-total').textContent = rp(finalTotal);
            if (!isGosend) {
                $('summary-shipping').textContent = 'Ambil di Toko (Gratis)';
            } else if (missingPin) {
                $('summary-shipping').textContent = 'Pilih titik di peta dulu';
            } else if (outOfRange) {
                $('summary-shipping').textContent = 'Di luar jangkauan (> 10 km)';
            } else if (window.__froshelfShippingEst) {
                const est = window.__froshelfShippingEst;
                $('summary-shipping').textContent = `Est. ${rp(est.min_fee)}–${rp(est.max_fee)} (ke driver)`;
            } else {
                $('summary-shipping').textContent = `Menghitung estimasi (${window.__froshelfDistanceKm.toFixed(1)} km)...`;
            }
            $('reseller-status-badge')?.classList.toggle('hidden', !isReseller);

            if (submitBtn) submitBtn.disabled = totalPacks === 0 || outOfRange || missingPin;
        }

        function syncPaymentOptions() {
            const isGosend = getDeliveryMethod() === 'gosend';
            const tunaiInput = document.querySelector('input[name="metode_bayar"][value="tunai"]');
            if (tunaiInput) {
                tunaiInput.disabled = isGosend;
                if (isGosend && tunaiInput.checked) {
                    const qrisInput = document.querySelector('input[name="metode_bayar"][value="qris"]');
                    if (qrisInput) qrisInput.checked = true;
                }
            }

            const selectedPay = document.querySelector('input[name="metode_bayar"]:checked')?.value || 'qris';
            document.querySelectorAll('.payment-option').forEach((card) => {
                const input = card.querySelector('input[type="radio"]');
                const disabled = Boolean(input?.disabled);
                const checked = Boolean(input?.checked);
                card.classList.toggle('opacity-40', disabled);
                card.classList.toggle('cursor-not-allowed', disabled);
                card.classList.toggle('border-2', checked);
                card.classList.toggle('border-[#2563EB]', checked);
                card.classList.toggle('bg-[#EFF6FF]', checked);
                card.classList.toggle('text-[#2563EB]', checked);
                card.classList.toggle('border-[#CBD5E1]', !checked);
                card.classList.toggle('bg-white', !checked);
            });

            $('checkout-qris-info')?.classList.toggle('hidden', selectedPay !== 'qris');
            const bankWrap = $('checkout-bank-wrap');
            if (bankWrap) {
                bankWrap.classList.toggle('hidden', selectedPay !== 'transfer');
                bankWrap.classList.toggle('flex', selectedPay === 'transfer');
            }
            $('checkout-tunai-info')?.classList.toggle('hidden', selectedPay !== 'tunai');

            const submitLabel = $('checkout-submit-label');
            if (submitLabel) {
                submitLabel.textContent = selectedPay === 'tunai' ? 'Buat Pesanan Sekarang' : 'Bayar Sekarang';
            }

            document.querySelectorAll('.bank-option').forEach((card) => {
                const input = card.querySelector('input[type="radio"]');
                const checked = Boolean(input?.checked);
                card.classList.toggle('border-2', checked);
                card.classList.toggle('border-[#2563EB]', checked);
                card.classList.toggle('bg-[#EFF6FF]', checked);
                card.classList.toggle('border-[#CBD5E1]', !checked);
                card.classList.toggle('bg-white', !checked);
                card.querySelector('.bank-check')?.classList.toggle('hidden', !checked);
            });
        }

        const STORE_LAT = {{ \App\Models\Transaction::STORE_LAT }};
        const STORE_LNG = {{ \App\Models\Transaction::STORE_LNG }};
        const MAX_KM = {{ \App\Models\Transaction::MAX_DELIVERY_KM }};
        const DELIVERY_RATE_PER_KM = {{ \App\Models\Transaction::DELIVERY_RATE_PER_KM }};
        const MIN_DELIVERY_FEE = {{ \App\Models\Transaction::MIN_DELIVERY_FEE }};
        window.__froshelfDistanceKm = null;

        let deliveryMap = null;
        let customerMarker = null;

        function haversineKm(lat1, lng1, lat2, lng2) {
            const toRad = (deg) => (deg * Math.PI) / 180;
            const R = 6371;
            const dLat = toRad(lat2 - lat1);
            const dLng = toRad(lng2 - lng1);
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
            return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 100) / 100;
        }

        let reverseGeocodeToken = 0;
        let estimateToken = 0;
        window.__froshelfShippingEst = null;

        function fetchShippingEstimate(lat, lng) {
            const box = $('distance-status-box');
            const myEstToken = ++estimateToken;
            window.__froshelfShippingEst = null;
            renderCheckout();

            fetch(`${estimateShippingUrl}?lat=${encodeURIComponent(lat)}&lng=${encodeURIComponent(lng)}`, {
                headers: { 'Accept': 'application/json' },
            })
                .then((res) => (res.ok ? res.json() : null))
                .then((data) => {
                    if (myEstToken !== estimateToken || !data) return;
                    window.__froshelfShippingEst = data;
                    if (box && data.within_range) {
                        const weatherTag = data.weather_surge_pct > 0
                            ? `${data.weather_label} (+${data.weather_surge_pct}%)`
                            : data.weather_label;
                        const timeTag = data.time_surge_pct > 0
                            ? `${data.time_label} (+${data.time_surge_pct}%)`
                            : data.time_label;

                        box.classList.remove('hidden', 'bg-[#FFE4E6]', 'text-[#93000A]');
                        box.classList.add('bg-[#DCFCE7]', 'text-[#047857]');
                        box.innerHTML = `
                            <div class="space-y-1">
                                <p class="font-bold">Perkiraan Ongkir GoSend: ${rp(data.min_fee)} – ${rp(data.max_fee)} <span class="font-normal">(bayar langsung ke driver)</span></p>
                                <p class="text-[11px] opacity-90">Rute jalan: ${Number(data.road_km).toFixed(1)} km (~${data.duration_min} mnt) · Cuaca: ${weatherTag} · Kondisi: ${timeTag}</p>
                            </div>
                        `;
                    }
                    renderCheckout();
                })
                .catch(() => {});
        }

        function reverseGeocodeAddress(lat, lng) {
            const addrInput = $('checkout-address');
            if (!addrInput) return;

            const myToken = ++reverseGeocodeToken;
            addrInput.placeholder = 'Mendeteksi alamat dari titik peta...';

            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id`)
                .then((res) => (res.ok ? res.json() : null))
                .then((data) => {
                    if (myToken !== reverseGeocodeToken || !data) return;
                    if (data.display_name) {
                        addrInput.value = data.display_name;
                    }
                })
                .catch(() => {})
                .finally(() => {
                    if (myToken === reverseGeocodeToken) {
                        addrInput.placeholder = 'Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan...';
                    }
                });
        }

        function setCustomerCoords(lat, lng, autoFillAddress = true) {
            if ($('checkout-lat')) $('checkout-lat').value = lat.toFixed(6);
            if ($('checkout-lng')) $('checkout-lng').value = lng.toFixed(6);

            const km = haversineKm(STORE_LAT, STORE_LNG, lat, lng);
            window.__froshelfDistanceKm = km;

            const box = $('distance-status-box');
            if (box) {
                box.classList.remove('hidden', 'bg-[#DCFCE7]', 'text-[#047857]', 'bg-[#FFE4E6]', 'text-[#93000A]');
                if (km <= MAX_KM) {
                    box.classList.add('bg-[#DCFCE7]', 'text-[#047857]');
                    box.textContent = `Jarak dari toko: ${km.toFixed(2)} km — Menghitung perkiraan ongkir GoSend berdasarkan rute jalan, cuaca & jam sibuk...`;
                    fetchShippingEstimate(lat, lng);
                } else {
                    window.__froshelfShippingEst = null;
                    box.classList.add('bg-[#FFE4E6]', 'text-[#93000A]');
                    box.textContent = `Jarak dari toko: ${km.toFixed(2)} km — Melebihi batas maksimal ${MAX_KM} km! Silakan pilih lokasi lebih dekat atau gunakan Ambil di Toko.`;
                }
            }

            if (autoFillAddress) {
                reverseGeocodeAddress(lat, lng);
            }

            if (deliveryMap && window.L) {
                if (!customerMarker) {
                    customerMarker = window.L.marker([lat, lng], { draggable: true }).addTo(deliveryMap);
                    customerMarker.on('dragend', () => {
                        const pos = customerMarker.getLatLng();
                        setCustomerCoords(pos.lat, pos.lng);
                    });
                } else {
                    customerMarker.setLatLng([lat, lng]);
                }
                deliveryMap.panTo([lat, lng]);
            }

            renderCheckout();
        }

        function initDeliveryMap() {
            if (!window.L || !$('delivery-map')) return;
            if (!deliveryMap) {
                deliveryMap = window.L.map('delivery-map').setView([STORE_LAT, STORE_LNG], 12);
                window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap',
                }).addTo(deliveryMap);

                window.L.circle([STORE_LAT, STORE_LNG], {
                    radius: MAX_KM * 1000,
                    color: '#2563EB',
                    fillColor: '#3B82F6',
                    fillOpacity: 0.08,
                    dashArray: '6 6',
                    weight: 2,
                }).addTo(deliveryMap);

                window.L.circleMarker([STORE_LAT, STORE_LNG], {
                    radius: 7,
                    color: '#1D4ED8',
                    fillColor: '#2563EB',
                    fillOpacity: 1,
                }).addTo(deliveryMap).bindPopup('Toko Frozen Shelly (Kemang Selatan)');

                deliveryMap.on('click', (e) => {
                    setCustomerCoords(e.latlng.lat, e.latlng.lng);
                });

                const initLat = parseFloat($('checkout-lat')?.value || '');
                const initLng = parseFloat($('checkout-lng')?.value || '');
                if (!Number.isNaN(initLat) && !Number.isNaN(initLng)) {
                    setCustomerCoords(initLat, initLng, !($('checkout-address')?.value || '').trim());
                }
            }
            setTimeout(() => deliveryMap?.invalidateSize(), 150);
        }

        $('use-gps-btn')?.addEventListener('click', () => {
            const box = $('distance-status-box');
            if (!navigator.geolocation) {
                if (box) {
                    box.classList.remove('hidden');
                    box.classList.add('bg-[#FFE4E6]', 'text-[#93000A]');
                    box.textContent = 'Browser tidak mendukung GPS. Klik langsung titik lokasi Anda pada peta.';
                }
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => setCustomerCoords(pos.coords.latitude, pos.coords.longitude),
                () => {
                    if (box) {
                        box.classList.remove('hidden');
                        box.classList.add('bg-[#FFE4E6]', 'text-[#93000A]');
                        box.textContent = 'Izin lokasi ditolak. Klik langsung titik alamat Anda pada peta di atas.';
                    }
                }
            );
        });

        function syncDeliveryOptions() {
            const isGosend = getDeliveryMethod() === 'gosend';

            document.querySelectorAll('.delivery-option').forEach((card) => {
                const input = card.querySelector('input[type="radio"]');
                if (input && input.checked) {
                    card.className = 'delivery-option relative flex items-start gap-3.5 p-5 rounded-xl border-2 border-[#2563EB] bg-[#EFF6FF] cursor-pointer transition-colors';
                } else {
                    card.className = 'delivery-option relative flex items-start gap-3.5 p-5 rounded-xl border border-[#CBD5E1] bg-white cursor-pointer hover:border-[#2563EB] transition-colors';
                }
            });

            const addrWrap = $('checkout-address-wrap');
            if (addrWrap) {
                addrWrap.classList.toggle('hidden', !isGosend);
                addrWrap.classList.toggle('flex', isGosend);
            }

            if (isGosend) {
                initDeliveryMap();
            }

            syncPaymentOptions();
            renderCheckout();
        }

        $('checkout-items-container')?.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-qty-action]');
            if (!btn) return;
            const action = btn.getAttribute('data-qty-action');
            const id = btn.getAttribute('data-id');
            const p = products[id];
            if (!p) return;

            const current = cart.get(id) || 0;
            if (action === 'plus') {
                cart.set(id, Math.min(current + 1, p.stok));
            } else if (action === 'minus') {
                if (current > 1) cart.set(id, current - 1);
                else cart.delete(id);
            } else if (action === 'remove') {
                cart.delete(id);
            }
            saveCart();
            renderCheckout();
        });

        document.querySelectorAll('input[name="metode_pengiriman"]').forEach((radio) => {
            radio.addEventListener('change', syncDeliveryOptions);
        });
        document.querySelectorAll('input[name="metode_bayar"], input[name="bank_tujuan"]').forEach((radio) => {
            radio.addEventListener('change', syncPaymentOptions);
        });

        let waDebounce = null;
        const checkResellerStatus = () => {
            const wa = ($('checkout-phone')?.value || '').trim();
            if (wa.replace(/[^0-9]/g, '').length < 8) {
                if (isReseller) {
                    isReseller = false;
                    renderCheckout();
                }
                return;
            }
            fetch(`${checkResellerUrl}?nomor_wa=${encodeURIComponent(wa)}`)
                .then((res) => res.json())
                .then((data) => {
                    isReseller = Boolean(data.is_reseller);
                    renderCheckout();
                })
                .catch(() => {});
        };

        $('checkout-phone')?.addEventListener('input', () => {
            clearTimeout(waDebounce);
            waDebounce = setTimeout(checkResellerStatus, 350);
        });

        loadCart();
        syncDeliveryOptions();
        if (($('checkout-phone')?.value || '').trim().length >= 8) {
            checkResellerStatus();
        }
    })();
    </script>
</body>
</html>
