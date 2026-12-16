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
                            Periksa pesanan, lengkapi data pengambilan atau pengiriman, lalu kirim format order langsung ke WhatsApp Frozen Shelly.
                        </p>
                    </div>
                </div>

                {{-- 2-Column Checkout Grid: Left (Daftar Pesanan + Data Pemesan) | Right (Ringkasan Pembayaran) --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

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
                                                <span class="text-xs sm:text-sm text-[#475569]">Instant &amp; SameDay • Ongkir sesuai aplikasi</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                {{-- Alamat Pengiriman (Conditional for GoSend) --}}
                                <div id="checkout-address-wrap" class="hidden flex-col gap-4 rounded-xl border border-[#BFDBFE] bg-[#EFF6FF]/60 p-4">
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
                                        <span class="text-[#475569]">Pengambilan / Kurir</span>
                                        <span id="summary-shipping" class="font-semibold text-[#2563EB]">Ambil di Toko (Gratis)</span>
                                    </div>
                                    <div class="pt-4 border-t border-[#CBD5E1] flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-base font-semibold text-[#0F172A] whitespace-nowrap">Total Pembayaran</span>
                                        <span id="summary-grand-total" class="text-2xl sm:text-[32px] font-extrabold text-[#2563EB] tabular-nums whitespace-nowrap shrink-0">Rp 0</span>
                                    </div>
                                </div>

                                {{-- Live WhatsApp Message Preview --}}
                                <div class="flex flex-col gap-2.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-[#0F172A]">Preview Format Pesan WhatsApp</span>
                                        <span id="copy-wa-toast" class="hidden px-3 py-1 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold">Format disalin!</span>
                                    </div>
                                    <pre id="wa-preview-box" class="p-4 sm:p-5 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1] text-xs sm:text-sm text-[#0F172A] whitespace-pre-wrap font-sans leading-relaxed">Halo Frozen Shelly, saya mau pesan:</pre>
                                </div>

                                {{-- Primary WhatsApp CTA + Copy Secondary CTA --}}
                                <div class="flex flex-col gap-3 pt-1">
                                    <button id="checkout-send-wa-btn"
                                            type="button"
                                            class="w-full min-h-[54px] inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-[#25D366] text-white hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366] font-semibold text-sm transition-opacity shadow-sm disabled:opacity-45 disabled:cursor-not-allowed">
                                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.75-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.41-.07.65.5.24.58.82 2.01.89 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.45.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                                        </svg>
                                        <span>Kirim Pesan WhatsApp</span>
                                    </button>

                                    <button id="checkout-copy-btn"
                                            type="button"
                                            class="w-full min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white text-[#0F172A] border border-[#CBD5E1] hover:bg-[#EFF6FF] font-semibold text-sm transition-colors">
                                        <svg class="w-4 h-4 text-[#475569]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                        </svg>
                                        <span>Salin Format Pesan</span>
                                    </button>
                                </div>

                                <p class="text-xs sm:text-sm text-[#475569] text-center">
                                    Pembayaran dilakukan via QRIS / Transfer Bank / Tunai saat konfirmasi admin di WhatsApp.
                                </p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>

        {{-- Full Storefront Footer --}}
        @include('customer.partials.footer', ['activePage' => 'checkout', 'categories' => $categories])
    </div>

    <script>
    (() => {
        const products = @json($productMap);
        const checkResellerUrl = @json(route('customer.order.check_reseller'));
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

            $('header-cart-badge').textContent = String(totalPacks);
            $('checkout-item-count').textContent = `${cart.size} produk`;
            $('summary-qty-total').textContent = String(totalPacks);
            $('summary-subtotal').textContent = rp(grandTotal);
            $('summary-grand-total').textContent = rp(grandTotal);
            $('summary-shipping').textContent = getDeliveryMethod() === 'ambil' ? 'Ambil di Toko (Gratis)' : 'Sesuai Tarif GoSend';
            $('reseller-status-badge')?.classList.toggle('hidden', !isReseller);

            if (waBtn) waBtn.disabled = totalPacks === 0;

            $('wa-preview-box').textContent = buildWhatsAppMessage();
        }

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

        ['checkout-name', 'checkout-address', 'checkout-patokan', 'checkout-notes'].forEach((id) => {
            $(id)?.addEventListener('input', () => {
                $('wa-preview-box').textContent = buildWhatsAppMessage();
            });
        });

        let waDebounce = null;
        const checkResellerStatus = () => {
            const wa = ($('checkout-phone')?.value || '').trim();
            if (wa.replace(/[^0-9]/g, '').length < 8) {
                if (isReseller) {
                    isReseller = false;
                    renderCheckout();
                } else {
                    $('wa-preview-box').textContent = buildWhatsAppMessage();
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
            $('wa-preview-box').textContent = buildWhatsAppMessage();
            clearTimeout(waDebounce);
            waDebounce = setTimeout(checkResellerStatus, 350);
        });

        $('checkout-send-wa-btn')?.addEventListener('click', () => {
            const msg = buildWhatsAppMessage();
            window.open(`https://wa.me/${storeWaNumber}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
        });

        $('checkout-copy-btn')?.addEventListener('click', async () => {
            const msg = buildWhatsAppMessage();
            try {
                await navigator.clipboard.writeText(msg);
            } catch (_) {}
            const toast = $('copy-wa-toast');
            if (toast) {
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 2000);
            }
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
