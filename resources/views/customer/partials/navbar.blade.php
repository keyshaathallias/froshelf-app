@php
    $page = $activePage ?? 'catalog';
    $isCatalog = $page === 'catalog';
    $isCheckout = $page === 'checkout';
    $isTrack = $page === 'track';
@endphp

<div class="sticky top-3 z-30 px-3 sm:px-6 lg:px-8 pt-3 print:hidden">
    <header class="mx-auto max-w-7xl rounded-2xl sm:rounded-full bg-white/95 backdrop-blur-sm border border-[#CBD5E1]/80 shadow-[0_8px_28px_-6px_rgba(15,23,42,0.08)] px-3.5 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-4">
        {{-- Left: Snowflake Logo + Brand Name Only --}}
        <a href="{{ route('customer.order') }}#beranda"
           class="flex items-center gap-2 sm:gap-2.5 shrink-0 rounded-full focus-visible:outline-none">
            <img src="{{ asset('images/storefront/logo_snowflake.png') }}"
                 alt="Logo Frozen Shelly"
                 class="w-8 h-8 sm:w-9 sm:h-9 object-contain shrink-0">
            <span class="text-base sm:text-lg font-extrabold tracking-tight text-[#2563EB]">Frozen Shelly</span>
        </a>

        {{-- Center: Menu Links + Keranjang Pill --}}
        <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-5 lg:gap-8">
            <a href="{{ $isCatalog ? '#beranda' : route('customer.order') . '#beranda' }}"
               @if ($isCatalog) data-nav-link="beranda" @endif
               class="nav-menu-link hidden md:inline-block text-sm font-semibold pb-0.5 transition-colors border-b-2 {{ $isCatalog ? 'text-[#2563EB] border-[#2563EB]' : 'text-[#475569] border-transparent hover:text-[#2563EB] hover:border-[#2563EB]' }}">
                Beranda
            </a>
            <a href="{{ $isCatalog ? '#terlaris' : route('customer.order') . '#terlaris' }}"
               @if ($isCatalog) data-nav-link="terlaris" @endif
               class="nav-menu-link hidden md:inline-block text-sm font-semibold text-[#475569] border-b-2 border-transparent pb-0.5 hover:text-[#2563EB] hover:border-[#2563EB] transition-colors">
                Terlaris
            </a>
            <a href="{{ $isCatalog ? '#lokasi' : route('customer.order') . '#lokasi' }}"
               class="nav-menu-link hidden md:inline-block text-sm font-semibold text-[#475569] border-b-2 border-transparent pb-0.5 hover:text-[#2563EB] hover:border-[#2563EB] transition-colors">
                Lokasi
            </a>
            <a href="{{ route('customer.order.track') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold pb-0.5 transition-colors border-b-2 {{ $isTrack ? 'text-[#2563EB] border-[#2563EB]' : 'text-[#475569] border-transparent hover:text-[#2563EB] hover:border-[#2563EB]' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                </svg>
                <span class="hidden sm:inline">Cek Pesanan</span>
                <span class="sm:hidden">Riwayat</span>
            </a>

            <a href="{{ route('customer.order.checkout') }}"
               class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-full transition-colors shadow-xs {{ $isCheckout ? 'bg-[#2563EB] text-white' : 'bg-[#EFF6FF] text-[#2563EB] border border-[#BFDBFE] hover:bg-[#DBEAFE]' }}">
                <svg class="w-4 h-4 sm:w-[18px] sm:h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold">Keranjang</span>
                <span id="header-cart-badge"
                      class="inline-flex items-center justify-center min-w-5 sm:min-w-6 h-5 sm:h-6 px-1.5 rounded-full text-xs font-bold tabular-nums {{ $isCheckout ? 'bg-white text-[#2563EB]' : 'bg-[#2563EB] text-white' }}">0</span>
            </a>
        </nav>

        {{-- Right: Masuk Staf / Kasir Button --}}
        <div class="flex items-center gap-1.5 shrink-0">
            @auth
                <a href="{{ auth()->user()->role === 'pemilik' ? route('dashboard') : route('transactions.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-xs sm:text-sm font-semibold shadow-xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span>{{ auth()->user()->role === 'pemilik' ? 'Dasbor' : 'Kasir' }}</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-[#F1F5F9] text-[#0F172A] border border-[#CBD5E1] hover:bg-[#EFF6FF] hover:text-[#2563EB] hover:border-[#93C5FD] text-xs sm:text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4 shrink-0 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                    </svg>
                    <span>Masuk Staf</span>
                </a>
            @endauth
        </div>
    </header>
</div>
