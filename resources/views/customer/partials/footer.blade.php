@php
    $isCheckout = ($activePage ?? 'catalog') === 'checkout';
@endphp

<footer class="bg-white border-t border-[#CBD5E1] px-4 sm:px-6 lg:px-8 pt-12 sm:pt-14 pb-16">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8">
        <div class="sm:col-span-2 lg:col-span-4 flex flex-col gap-3 lg:pr-6">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/storefront/logo_snowflake.png') }}" alt="Logo Frozen Shelly" class="w-9 h-9 object-contain">
                <span class="text-lg font-extrabold tracking-tight text-[#2563EB]">Frozen Shelly</span>
            </div>
            <p class="text-sm text-[#475569] leading-relaxed">
                Toko frozen food lokal terpercaya dengan stok gudang dan freezer terpantau real-time. Melayani pembelian eceran rumah tangga dan harga khusus reseller.
            </p>
        </div>

        <div class="lg:col-span-3 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#0F172A]">Kategori Barang</h3>
            <ul class="flex flex-col gap-2 text-sm text-[#475569]">
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ $isCheckout ? route('customer.order') . '#katalog' : '#katalog' }}"
                           @if (! $isCheckout) data-footer-cat="{{ $category->id }}" @endif
                           class="hover:text-[#2563EB] transition-colors">
                            {{ $category->nama_kategori }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-2 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#0F172A]">Merek</h3>
            <ul class="flex flex-col gap-2 text-sm text-[#475569]">
                <li><span>Kanzler</span></li>
                <li><span>Fiesta</span></li>
                <li><span>Belfoods</span></li>
                <li><span>Sumber Selera</span></li>
                <li><span>Cedea &amp; MyTaste</span></li>
            </ul>
        </div>

        <div class="sm:col-span-2 lg:col-span-3 flex flex-col gap-3">
            <h3 class="text-sm font-bold text-[#0F172A]">Lokasi Tempat</h3>
            <div class="flex flex-col gap-2 text-sm text-[#475569]">
                <p class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#2563EB] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    <span>Jl. Raya Kemang Selatan No. 48, Jakarta Selatan (Gudang Freezer -18°C)</span>
                </p>
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#2563EB] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>Setiap Hari: 08.00 – 21.00 WIB</span>
                </p>
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#25D366] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2z" />
                    </svg>
                    <a href="https://wa.me/6281288904410" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] tabular-nums">0812-8890-4410 (WhatsApp)</a>
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto mt-10 pt-6 border-t border-[#CBD5E1] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-[#64748B]">
        <span>© {{ date('Y') }} Frozen Shelly. Semua stok diperbarui langsung dari gudang freezer kami.</span>
        <span>Ambil di Toko • GoSend Instant &amp; SameDay</span>
    </div>
</footer>
