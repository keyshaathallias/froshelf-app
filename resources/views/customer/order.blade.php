@php
    $availableProducts = $products->where('stok_saat_ini', '>', 0)->values();
    $outOfStockProducts = $products->where('stok_saat_ini', '<=', 0)->values();
    $bestSellers = $availableProducts->take(4);

    $resolveProductImage = function ($product): string {
        $sku = strtoupper((string) ($product->kode_sku ?? ''));
        $name = mb_strtolower((string) ($product->nama_produk ?? ''));
        $cat = mb_strtolower((string) ($product->category?->nama_kategori ?? ''));

        $file = match (true) {
            str_contains($name, 'nugget sapi') || $sku === 'NGS-002' => 'nugget-sapi.jpg',
            str_contains($name, 'nugget') || str_starts_with($sku, 'NGS') => 'nugget.jpg',
            str_contains($name, 'sosis') || str_starts_with($sku, 'SOS') => 'sosis.jpg',
            str_contains($name, 'bakso') || str_starts_with($sku, 'BSO') => 'bakso.jpg',
            str_contains($name, 'otak') || str_starts_with($sku, 'OTK') => 'otak.jpg',
            str_contains($name, 'wedges') || $sku === 'KNT-002' => 'wedges.jpg',
            str_contains($name, 'kentang') || str_starts_with($sku, 'KNT') => 'kentang.jpg',
            str_contains($name, 'sambal') || $sku === 'SSS-001' => 'saus-sambal.jpg',
            str_contains($name, 'tomat') || $sku === 'SSS-002' => 'saus-tomat.jpg',
            str_contains($name, 'bumbu') || str_contains($name, 'kaldu') || str_starts_with($sku, 'BMB') => 'bumbu.jpg',
            str_contains($cat, 'bakso') || str_contains($cat, 'ikan') => 'bakso.jpg',
            str_contains($cat, 'kentang') || str_contains($cat, 'camilan') => 'kentang.jpg',
            str_contains($cat, 'saus') || str_contains($cat, 'bumbu') => 'saus-tomat.jpg',
            default => 'nugget.jpg',
        };

        return asset('images/storefront/' . $file);
    };

    $resolveCategoryCutout = function (string $catName): string {
        $cat = mb_strtolower($catName);

        $file = match (true) {
            str_contains($cat, 'bakso') || str_contains($cat, 'ikan') => 'cat_bakso_ikan_nobg.png',
            str_contains($cat, 'kentang') || str_contains($cat, 'camilan') => 'cat_kentang_camilan_nobg.png',
            str_contains($cat, 'saus') || str_contains($cat, 'bumbu') => 'cat_saus_bumbu_nobg.png',
            default => 'cat_nugget_sosis_nobg.png',
        };

        return asset('images/storefront/' . $file);
    };

    $resolveProductCopy = function ($product): array {
        $sku = strtoupper((string) ($product->kode_sku ?? ''));
        $name = mb_strtolower((string) ($product->nama_produk ?? ''));
        $cat = mb_strtolower((string) ($product->category?->nama_kategori ?? ''));

        return match (true) {
            str_contains($name, 'nugget sapi') || $sku === 'NGS-002' => [
                'desc' => 'Nugget daging sapi pilihan dengan tekstur padat, gurih, dan lapisan tepung renyah yang praktis untuk lauk keluarga.',
                'tip' => 'Goreng dalam minyak panas 170°C selama 3–4 menit hingga kecokelatan. Simpan di freezer -18°C.',
            ],
            str_contains($name, 'nugget') || str_starts_with($sku, 'NGS') => [
                'desc' => 'Nugget ayam olahan premium yang renyah di luar dan juicy di dalam, cocok untuk bekal maupun camilan keluarga.',
                'tip' => 'Goreng langsung dari kondisi beku selama 3–4 menit hingga kuning keemasan. Simpan di freezer -18°C.',
            ],
            str_contains($name, 'sosis') || str_starts_with($sku, 'SOS') => [
                'desc' => 'Sosis sapi olahan daging pilihan dengan tekstur kenyal dan rasa gurih pas untuk tumisan, panggangan, maupun camilan.',
                'tip' => 'Panggang atau tumis dengan sedikit margarin selama 3–4 menit. Simpan selalu di freezer -18°C.',
            ],
            str_contains($name, 'bakso') || str_starts_with($sku, 'BSO') => [
                'desc' => 'Bakso daging sapi kenyal alami dengan cita rasa kaldu gurih yang nikmat untuk bakso kuah, tumisan, atau panggangan.',
                'tip' => 'Rebus dalam air mendidih selama 4–5 menit hingga mengapung. Simpan di freezer -18°C.',
            ],
            str_contains($name, 'otak') || str_starts_with($sku, 'OTK') => [
                'desc' => 'Otak-otak ikan olahan berkualitas dengan aroma ikan segar dan bumbu rempah pas. Enak digoreng maupun dibakar.',
                'tip' => 'Goreng sebentar hingga mekar keemasan dan sajikan dengan saus sambal favorit.',
            ],
            str_contains($name, 'wedges') || $sku === 'KNT-002' => [
                'desc' => 'Potongan kentang wedges berbumbu gurih dengan tekstur lembut di dalam dan garing di luar ala kafe.',
                'tip' => 'Goreng dalam minyak panas 175°C atau panggang di air fryer selama 8–10 menit hingga renyah.',
            ],
            str_contains($name, 'kentang') || str_starts_with($sku, 'KNT') => [
                'desc' => 'Kentang goreng potongan shoestring renyah dan gurih, kemasan ekonomis untuk stok rumah maupun usaha kuliner.',
                'tip' => 'Goreng langsung dalam keadaan beku pada minyak panas 175°C selama 3 menit tanpa dicairkan terlebih dahulu.',
            ],
            str_contains($name, 'sambal') || $sku === 'SSS-001' => [
                'desc' => 'Saus sambal pedas gurih dengan cabai pilihan, cocok sebagai cocolan nugget, sosis, kentang goreng, dan camilan beku.',
                'tip' => 'Simpan di tempat sejuk dan kering setelah dibuka agar rasa dan kesegaran tetap terjaga.',
            ],
            str_contains($name, 'tomat') || $sku === 'SSS-002' => [
                'desc' => 'Saus tomat kental manis segar untuk pelengkap kentang goreng, sosis bakar, dan masakan rumah tangga.',
                'tip' => 'Tutup rapat kembali setelah dipakai dan simpan di kulkas atau rak sejuk.',
            ],
            str_contains($name, 'bumbu') || str_contains($name, 'kaldu') || str_starts_with($sku, 'BMB') => [
                'desc' => 'Bumbu serbaguna dan kaldu gurih praktis untuk melengkapi kuah bakso, tumisan, dan marinasi lauk.',
                'tip' => 'Simpan dalam wadah tertutup rapat di area kering bebas lembap.',
            ],
            str_contains($cat, 'bakso') || str_contains($cat, 'ikan') => [
                'desc' => 'Olahan daging sapi dan ikan pilihan berkualitas dengan penyimpanan cold-chain terjaga.',
                'tip' => 'Simpan di freezer bersuhu -18°C sebelum diolah agar kesegaran tetap optimal.',
            ],
            default => [
                'desc' => 'Produk pilihan Frozen Shelly dengan kualitas terjaga dan siap diolah praktis untuk keluarga maupun reseller.',
                'tip' => 'Simpan sesuai anjuran lokasi penyimpanan agar kualitas produk tetap prima.',
            ],
        };
    };

    $richProductMap = $products->mapWithKeys(function ($p) use ($resolveProductImage, $resolveProductCopy) {
        $copy = $resolveProductCopy($p);
        return [
            $p->id => [
                'id' => $p->id,
                'sku' => $p->kode_sku,
                'nama' => $p->nama_produk,
                'kategori' => $p->category?->nama_kategori ?? 'Lainnya',
                'lokasi' => $p->lokasi_penyimpanan,
                'expired' => optional($p->tanggal_expired)->format('d M Y') ?? '-',
                'normal' => (int) $p->harga_normal,
                'reseller' => (int) $p->harga_reseller,
                'stok' => (int) $p->stok_saat_ini,
                'image' => $resolveProductImage($p),
                'desc' => $copy['desc'],
                'tip' => $copy['tip'],
                'bestseller' => false,
            ],
        ];
    });

    $bestSellerIds = $bestSellers->pluck('id')->all();
    $richProductMap = $richProductMap->map(function ($item) use ($bestSellerIds) {
        $item['bestseller'] = in_array($item['id'], $bestSellerIds, true);
        return $item;
    });

    $fallbackOutOfStock = [
        [
            'nama' => 'Belfoods Royal Chicken Stick',
            'meta' => '500g • Freezer 1',
            'normal' => 39000,
            'reseller' => 35500,
            'image' => asset('images/storefront/nugget.jpg'),
        ],
        [
            'nama' => 'So Good Bakso Kuah Sapi',
            'meta' => '500g • Freezer 2',
            'normal' => 46000,
            'reseller' => 42000,
            'image' => asset('images/storefront/bakso.jpg'),
        ],
        [
            'nama' => 'Fiesta French Fries Crinkle 1 kg',
            'meta' => '1 kg • Freezer 2',
            'normal' => 41000,
            'reseller' => 37500,
            'image' => asset('images/storefront/kentang.jpg'),
        ],
        [
            'nama' => 'Cedea Fish Roll 500g',
            'meta' => '500g • Freezer 1',
            'normal' => 32000,
            'reseller' => 28500,
            'image' => asset('images/storefront/otak.jpg'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Frozen Shelly — Katalog Frozen Food &amp; Pesan WhatsApp</title>
    <link rel="icon" type="image/png" href="{{ asset('images/storefront/logo_snowflake.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#F7F8FC] text-[#0F172A] font-sans antialiased selection:bg-[#DBEAFE] selection:text-[#2563EB]">
    <div class="min-h-screen flex flex-col">

        {{-- 1. Floating White Pill Navbar --}}
        @include('customer.partials.navbar', ['activePage' => 'catalog'])

        <main id="beranda" class="flex-1">
            {{-- Validation / Feedback Banner --}}
            @if ($errors->any())
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="rounded-2xl border border-[#BA1A1A]/30 bg-[#FFDAD6] px-4 py-3 text-sm text-[#93000A]">
                        <p class="font-bold">Pesanan belum bisa diproses:</p>
                        <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- 2. Main Hero Banner (Blue Gradient + Swappable Custom Image Slot) --}}
            <section class="px-4 sm:px-6 lg:px-8 pt-5 sm:pt-7 pb-4">
                <div class="max-w-7xl mx-auto">
                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2563EB] via-[#2563EB] to-[#1D4ED8] text-white shadow-sm px-6 py-8 sm:px-10 sm:py-10 lg:px-14 lg:py-11 grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-8">
                        <div class="absolute inset-0 terlaris-rays pointer-events-none"></div>
                        <div
                            class="hidden lg:block absolute right-12 top-1/2 -translate-y-1/2 w-80 h-64 rounded-full bg-white opacity-30 blur-2xl pointer-events-none">
                        </div>

                        {{-- Subtle Snowflake Accents --}}
                        <svg class="absolute top-6 left-8 w-6 h-6 text-[#5CE1E6] opacity-35 pointer-events-none"
                            viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <svg class="absolute bottom-6 left-[44%] w-5 h-5 text-[#5CE1E6] opacity-25 pointer-events-none hidden sm:block"
                            viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <svg class="absolute top-8 left-[54%] w-7 h-7 text-white opacity-20 pointer-events-none hidden sm:block"
                            viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <svg class="absolute bottom-6 right-8 w-6 h-6 text-[#5CE1E6] opacity-30 pointer-events-none"
                            viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        {{-- Left Copywriting --}}
                        <div class="relative z-10 lg:col-span-7 flex flex-col items-start gap-3.5 sm:gap-4">
                            <h1
                                class="text-[30px] sm:text-[38px] lg:text-[44px] font-extrabold leading-[1.15] tracking-tight text-white text-balance">
                                Cek Stok Real-Time, Pesan Kilat via WhatsApp!
                            </h1>

                            <p class="text-sm sm:text-base text-white/90 max-w-xl leading-relaxed">
                                Cek ketersediaan nugget, sosis, hingga bakso di web, masukkan pilihanmu ke keranjang,
                                lalu pesan praktis via WhatsApp atau langsung ambil di toko.
                            </p>

                            <div class="pt-1 flex flex-wrap items-center gap-3">
                                <a href="#katalog"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-[#2563EB] hover:bg-[#EFF6FF] font-semibold text-sm shadow-sm transition-colors">
                                    <span>Lihat Katalog Stok</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Right Custom Frozen Shelly Hero Banner Image Slot --}}
                        <div class="relative z-10 lg:col-span-5 flex items-center justify-center">
                            <div id="custom-hero-banner-slot"
                                class="relative w-full flex items-center justify-center py-2">
                                <div
                                    class="absolute inset-x-6 inset-y-4 rounded-full bg-white opacity-80 blur-2xl pointer-events-none">
                                </div>
                                <div
                                    class="absolute w-60 h-44 rounded-full bg-white opacity-60 blur-xl pointer-events-none">
                                </div>

                                <svg class="absolute -top-1 left-4 z-20 w-6 h-6 text-white opacity-80 pointer-events-none"
                                    viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path
                                        d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <svg class="absolute top-3 right-2 z-20 w-7 h-7 text-[#5CE1E6] opacity-90 pointer-events-none"
                                    viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path
                                        d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <svg class="absolute bottom-2 left-2 z-20 w-5 h-5 text-[#5CE1E6] opacity-85 pointer-events-none"
                                    viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path
                                        d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                <img src="{{ asset('images/storefront/hero_promo_nobg.png') }}"
                                    alt="Aneka produk frozen food unggulan Frozen Shelly"
                                    class="relative z-10 w-full h-48 sm:h-56 lg:h-64 object-contain drop-shadow-xl">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Centered Search Bar Directly Below Hero --}}
            <section class="px-4 sm:px-6 lg:px-8 py-4">
                <div class="max-w-3xl mx-auto">
                    <form id="catalog-search-form" role="search"
                        class="flex items-center w-full bg-white border border-[#CBD5E1] rounded-full p-1.5 pl-4 sm:pl-6 shadow-sm focus-within:ring-2 focus-within:ring-[#2563EB]/25 focus-within:border-[#2563EB] transition-shadow">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#2563EB] mr-2.5 sm:mr-3 shrink-0" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <label for="catalog-search-input" class="sr-only">Cari produk frozen food</label>
                        <input id="catalog-search-input" type="search" data-catalog-search
                            placeholder="Cari nugget, sosis, bakso, kentang..."
                            class="w-full min-w-0 bg-transparent border-0 focus:outline-none focus:ring-0 text-sm text-[#0F172A] placeholder:text-[#64748B]">
                        <button type="submit"
                            class="inline-flex items-center justify-center px-4 sm:px-6 py-2.5 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-xs sm:text-sm font-semibold transition-colors shrink-0">
                            <span class="hidden sm:inline">Cari Produk</span>
                            <span class="sm:hidden">Cari</span>
                        </button>
                    </form>
                </div>
            </section>

            {{-- 4. Category Filter Strip & Main Product Catalog Grid --}}
            <section id="katalog" class="px-4 sm:px-6 lg:px-8 pt-3 pb-12">
                <div class="max-w-7xl mx-auto flex flex-col gap-6">
                    {{-- Category Filter Strip with Cutout Images & Reseller Status Pill --}}
                    <div
                        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 border-b border-[#CBD5E1] pb-4">
                        <div id="category-chips"
                            class="flex items-center gap-2 sm:gap-3 overflow-x-auto pb-1 lg:pb-0 lg:flex-wrap"
                            role="group" aria-label="Filter kategori produk">
                            <button type="button" data-cat-filter="all" aria-pressed="true"
                                class="category-chip inline-flex items-center gap-2 pl-2.5 pr-4 py-1.5 rounded-full bg-[#2563EB] text-white shadow-sm shrink-0 text-xs sm:text-sm font-semibold transition-colors">
                                <img src="{{ asset('images/storefront/hero_promo_nobg.png') }}" alt=""
                                    aria-hidden="true" class="w-7 h-7 object-contain shrink-0">
                                <span>Semua</span>
                            </button>

                            @foreach ($categories as $category)
                                <button type="button" data-cat-filter="{{ $category->id }}" aria-pressed="false"
                                    class="category-chip inline-flex items-center gap-2 pl-2.5 pr-4 py-1.5 rounded-full bg-white text-[#0F172A] border border-[#CBD5E1] hover:bg-[#EFF6FF] hover:text-[#2563EB] shrink-0 text-xs sm:text-sm font-semibold transition-colors">
                                    <img src="{{ $resolveCategoryCutout($category->nama_kategori) }}" alt=""
                                        aria-hidden="true" class="w-7 h-7 object-contain shrink-0">
                                    <span>{{ $category->nama_kategori }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between lg:justify-end gap-3 shrink-0">
                            <p id="catalog-count-label" class="text-xs sm:text-sm text-[#475569] tabular-nums">
                                Menampilkan {{ $availableProducts->count() }} produk
                            </p>
                        </div>
                    </div>

                    {{-- Main Product Grid --}}
                    @if ($availableProducts->isEmpty())
                        <div class="rounded-2xl border border-[#CBD5E1] bg-white p-10 text-center shadow-sm">
                            <p class="text-base font-bold text-[#0F172A]">Belum ada produk tersedia di stok saat ini</p>
                            <p class="mt-1 text-sm text-[#64748B]">Silakan hubungi WhatsApp kami atau cek kembali beberapa
                                saat lagi.</p>
                        </div>
                    @else
                        <div id="catalog-grid"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-stretch">
                            @foreach ($availableProducts as $product)
                                <article data-product-card data-product-id="{{ $product->id }}"
                                    data-category="{{ $product->category_id }}"
                                    data-name="{{ mb_strtolower($product->nama_produk . ' ' . $product->kode_sku) }}"
                                    class="flex flex-col justify-between bg-white rounded-2xl border border-[#CBD5E1]/90 p-4 shadow-sm hover:shadow-md hover:border-[#93C5FD] transition-all h-full cursor-pointer">
                                    <div>
                                        {{-- 1. Product Image + Real-Time Stock Badge --}}
                                        <div class="relative mb-3 overflow-hidden rounded-xl bg-[#F1F5F9] aspect-[4/3]">
                                            <img src="{{ $resolveProductImage($product) }}" alt="{{ $product->nama_produk }}"
                                                class="w-full h-full object-cover">
                                            <span
                                                class="absolute top-2.5 left-2.5 inline-flex items-center px-2.5 py-0.5 rounded-full bg-white/90 text-[#1E3A8A] text-[11px] font-semibold shadow-xs">
                                                {{ $product->lokasi_penyimpanan }}
                                            </span>
                                            <span
                                                class="absolute top-2.5 right-2.5 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold shadow-xs tabular-nums">
                                                Tersedia: {{ $product->stok_saat_ini }}
                                            </span>
                                        </div>

                                        {{-- 2. Price Top & Most Prominent (Tabular) --}}
                                        <div class="flex flex-col gap-0.5 mb-2">
                                            <div class="flex items-baseline gap-2">
                                                <span data-price-display="{{ $product->id }}"
                                                    class="text-lg font-bold text-[#2563EB] tabular-nums">
                                                    Rp {{ number_format($product->harga_normal, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Eceran</span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-xs font-semibold text-[#1D4ED8] tabular-nums">
                                                    Rp {{ number_format($product->harga_reseller, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Reseller</span>
                                            </div>
                                        </div>

                                        {{-- 3. Product Title & SKU/Storage Details --}}
                                        <header class="mb-4">
                                            <h3 class="text-sm sm:text-base font-bold text-[#0F172A] leading-snug line-clamp-2">
                                                {{ $product->nama_produk }}
                                            </h3>
                                            <p class="text-xs text-[#64748B] mt-0.5">
                                                {{ $product->category?->nama_kategori ?? 'Produk Beku' }} •
                                                {{ $product->kode_sku }}
                                            </p>
                                        </header>
                                    </div>

                                    <footer data-card-action="{{ $product->id }}" class="pt-1">
                                        <button type="button" data-add-cart="{{ $product->id }}"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-sm font-semibold transition-colors">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                                            </svg>
                                            <span>+ Keranjang</span>
                                        </button>
                                    </footer>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    <div id="catalog-empty"
                        class="hidden rounded-2xl border border-[#CBD5E1] bg-white py-12 text-center shadow-sm">
                        <p class="text-base font-bold text-[#0F172A]">Produk tidak ditemukan</p>
                        <p class="mt-1 text-sm text-[#64748B]">Coba kata kunci lain atau pilih kategori "Semua".</p>
                    </div>
                </div>
            </section>

            {{-- 5. Dynamic Blue Section Divider Banner ("Lagi Banyak Dicari!") --}}
            @if ($bestSellers->isNotEmpty())
                <section id="terlaris" class="px-4 sm:px-6 lg:px-8 pt-2 pb-6">
                    <div class="max-w-7xl mx-auto">
                        <div
                            class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2563EB] via-[#2563EB] to-[#1D4ED8] text-white shadow-sm px-6 py-5 sm:px-9 sm:py-6 lg:px-12 lg:py-6 grid grid-cols-1 lg:grid-cols-12 items-center gap-5 lg:gap-8">
                            <div class="absolute inset-0 terlaris-rays pointer-events-none"></div>
                            <div
                                class="hidden lg:block absolute right-12 top-1/2 -translate-y-1/2 w-64 h-40 rounded-full bg-white opacity-35 blur-2xl pointer-events-none">
                            </div>

                            {{-- Snowflakes --}}
                            <svg class="absolute top-4 left-8 w-5 h-5 text-[#5CE1E6] opacity-30 pointer-events-none"
                                viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <svg class="absolute bottom-4 right-8 w-5 h-5 text-[#5CE1E6] opacity-30 pointer-events-none"
                                viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="M12 2V22M3.34 7L20.66 17M20.66 7L3.34 17M9.5 4.5L12 7L14.5 4.5M9.5 19.5L12 17L14.5 19.5"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <div class="relative z-10 lg:col-span-7 flex flex-col items-start gap-2">
                                <span
                                    class="font-semibold text-xs text-white bg-[#1E3A8A]/60 border border-white/20 px-3 py-0.5 rounded-full">
                                    Favorit Pelanggan Minggu Ini
                                </span>
                                <h2
                                    class="text-2xl sm:text-[30px] lg:text-[34px] font-extrabold leading-tight tracking-tight text-white">
                                    Lagi Banyak Dicari!
                                </h2>
                                <p class="text-xs sm:text-sm text-white/90 max-w-xl leading-relaxed">
                                    Pilihan terlaris pelanggan — pas buat stok kulkas keluarga di rumah maupun ide jualan
                                    reseller.
                                </p>
                            </div>

                            <div class="relative z-10 lg:col-span-5 flex items-center justify-center">
                                <div class="relative w-full flex items-center justify-center py-1">
                                    <div
                                        class="absolute inset-x-10 inset-y-2 rounded-full bg-white opacity-80 blur-2xl pointer-events-none">
                                    </div>
                                    <div
                                        class="absolute w-48 h-28 rounded-full bg-white opacity-60 blur-xl pointer-events-none">
                                    </div>
                                    <img src="{{ asset('images/storefront/terlaris_cluster_nobg.png') }}"
                                        alt="Kumpulan produk frozen food terlaris Frozen Shelly"
                                        class="relative z-10 w-full h-32 sm:h-36 lg:h-40 object-contain drop-shadow-xl">
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 6. Produk Terlaris Pop-Out Cards Grid --}}
                <section class="px-4 sm:px-6 lg:px-8 pb-14">
                    <div class="max-w-7xl mx-auto">
                        <div id="bestseller-grid"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-stretch">
                            @foreach ($bestSellers as $product)
                                <article data-product-id="{{ $product->id }}"
                                    class="relative flex flex-col justify-between bg-white rounded-2xl border-2 border-[#2563EB] p-4 shadow-[0_12px_28px_-6px_rgba(29,78,216,0.14)] hover:-translate-y-0.5 transition-transform h-full cursor-pointer">
                                    {{-- Blue Terlaris Corner Ribbon --}}
                                    <div
                                        class="absolute -left-2 top-3 z-20 inline-flex items-center gap-1.5 px-3.5 py-1 rounded-r-full rounded-tl-md bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] text-white text-xs font-bold shadow-md">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M12 2.25l2.92 5.92 6.53.95-4.72 4.6 1.11 6.51L12 17.16l-5.84 3.07 1.11-6.51-4.72-4.6 6.53-.95L12 2.25z" />
                                        </svg>
                                        <span>Terlaris</span>
                                        <span class="absolute left-0 -bottom-1.5 w-2 h-1.5 bg-[#1E3A8A] rounded-bl-sm"
                                            aria-hidden="true"></span>
                                    </div>

                                    <div>
                                        <div class="relative mb-3 overflow-hidden rounded-xl bg-[#F1F5F9] aspect-[4/3]">
                                            <img src="{{ $resolveProductImage($product) }}" alt="{{ $product->nama_produk }}"
                                                class="w-full h-full object-cover">
                                            <span
                                                class="absolute top-2.5 right-2.5 inline-flex items-center px-3 py-1 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold shadow-xs tabular-nums">
                                                Tersedia: {{ $product->stok_saat_ini }}
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-0.5 mb-2">
                                            <div class="flex items-baseline gap-2">
                                                <span data-price-display="{{ $product->id }}"
                                                    class="text-lg font-bold text-[#2563EB] tabular-nums">
                                                    Rp {{ number_format($product->harga_normal, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Eceran</span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-xs font-semibold text-[#1D4ED8] tabular-nums">
                                                    Rp {{ number_format($product->harga_reseller, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Reseller</span>
                                            </div>
                                        </div>

                                        <header class="mb-4">
                                            <h3 class="text-sm sm:text-base font-bold text-[#0F172A] leading-snug line-clamp-2">
                                                {{ $product->nama_produk }}
                                            </h3>
                                            <p class="text-xs text-[#64748B] mt-0.5">
                                                {{ $product->lokasi_penyimpanan }} • {{ $product->kode_sku }}
                                            </p>
                                        </header>
                                    </div>

                                    <footer data-card-action="{{ $product->id }}" class="pt-1">
                                        <button type="button" data-add-cart="{{ $product->id }}"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-sm font-semibold transition-colors">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                                            </svg>
                                            <span>+ Keranjang</span>
                                        </button>
                                    </footer>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 7. Store Location & Google Maps Section --}}
            <section id="lokasi" class="px-4 sm:px-6 lg:px-8 pt-2 pb-12">
                <div class="max-w-7xl mx-auto">
                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2563EB] via-[#2563EB] to-[#1D4ED8] text-white shadow-sm px-6 py-8 sm:px-10 sm:py-10 lg:px-14 lg:py-10 grid grid-cols-1 lg:grid-cols-12 items-stretch gap-8">
                        <div
                            class="absolute -top-8 -left-8 w-44 h-44 rounded-full bg-[#5CE1E6] opacity-40 blur-2xl pointer-events-none">
                        </div>

                        <div class="relative z-10 lg:col-span-6 flex flex-col justify-between gap-6">
                            <div class="flex flex-col gap-5">
                                <header class="flex items-center gap-4">
                                    <div class="relative shrink-0 flex items-center justify-center">
                                        <div
                                            class="absolute inset-0 rounded-full bg-[#5CE1E6] opacity-55 blur-xl pointer-events-none">
                                        </div>
                                        <img src="{{ asset('images/storefront/scooter_rider_heading_nobg.png') }}"
                                            alt="Ambil di Toko atau Kirim GoSend Frozen Shelly"
                                            class="relative z-10 h-20 sm:h-24 w-auto object-contain drop-shadow-lg">
                                    </div>
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <h2 class="text-xl sm:text-2xl font-bold text-white">Mau Belanja Langsung ke
                                            Toko?</h2>
                                        <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                                            Mampir ke toko &amp; gudang freezer kami untuk pilih produk favoritmu atau
                                            ambil pesanan dengan kode Pick-Up.
                                        </p>
                                    </div>
                                </header>

                                <div class="flex flex-col gap-3.5 text-sm">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-white text-[#2563EB] shadow-xs flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">Frozen Shelly</p>
                                            <p class="text-xs text-white/85">Jl. Raya Kemang Selatan No. 48, Jakarta
                                                Selatan (Gudang Freezer -18°C)</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-white text-[#2563EB] shadow-xs flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">Jam Operasional</p>
                                            <p class="text-xs text-white/85">Buka Setiap Hari • 08.00 – 21.00 WIB</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-white text-[#2563EB] shadow-xs flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">Ambil Cepat &amp; GoSend</p>
                                            <p class="text-xs text-white/85">Parkir motor &amp; mobil tersedia; order
                                                via web atau WhatsApp langsung disiapkan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="https://maps.google.com/?q=Jl.+Raya+Kemang+Selatan+No.+48,+Jakarta+Selatan"
                                target="_blank" rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white text-[#2563EB] hover:bg-[#EFF6FF] font-semibold text-sm transition-colors shadow-sm">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                </svg>
                                <span>Buka di Google Maps</span>
                            </a>
                        </div>

                        <a href="https://maps.google.com/?q=Jl.+Raya+Kemang+Selatan+No.+48,+Jakarta+Selatan"
                            target="_blank" rel="noopener noreferrer"
                            aria-label="Buka lokasi Frozen Shelly di Google Maps"
                            class="group relative z-10 lg:col-span-6 block w-full h-60 sm:h-72 lg:h-full min-h-[280px] rounded-xl bg-[#F1F5F9] overflow-hidden border-2 border-white/25 shadow-lg">
                            <img src="{{ asset('images/storefront/store_location_map.jpg') }}"
                                alt="Peta lokasi toko Frozen Shelly di Kemang Selatan"
                                class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                        </a>
                    </div>
                </div>
            </section>

            {{-- 8. Out-of-Stock Products Section (Bottom, Right Below Maps) --}}
            @php
                $hasDbOutOfStock = $outOfStockProducts->isNotEmpty();
                $outCount = $hasDbOutOfStock ? $outOfStockProducts->count() : count($fallbackOutOfStock);
            @endphp
            <section id="stok-habis" class="px-4 sm:px-6 lg:px-8 pt-2 pb-14">
                <div class="max-w-7xl mx-auto flex flex-col gap-6">
                    <div
                        class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 border-b border-[#CBD5E1] pb-4">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A]">Stok Sedang Habis</h2>
                            <p class="text-sm text-[#475569] mt-1">Produk berikut sementara kosong di freezer gudang dan
                                akan segera restok kembali.</p>
                        </div>
                        <p id="out-of-stock-count" class="text-xs sm:text-sm text-[#64748B] tabular-nums shrink-0">
                            {{ $outCount }} produk kosong
                        </p>
                    </div>

                    <div id="out-of-stock-grid"
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-stretch">
                        @if ($hasDbOutOfStock)
                            @foreach ($outOfStockProducts as $product)
                                <article data-product-card data-product-id="{{ $product->id }}"
                                    data-category="{{ $product->category_id }}"
                                    data-name="{{ mb_strtolower($product->nama_produk . ' ' . $product->kode_sku) }}"
                                    class="flex flex-col justify-between bg-white rounded-2xl border border-[#CBD5E1] p-4 h-full">
                                    <div>
                                        <div class="relative mb-3 overflow-hidden rounded-xl bg-[#EFF6FF] aspect-[4/3]">
                                            <img src="{{ $resolveProductImage($product) }}" alt="{{ $product->nama_produk }}"
                                                class="w-full h-full object-cover grayscale opacity-60">
                                            <span
                                                class="absolute top-2.5 right-2.5 inline-flex items-center px-3.5 py-1 rounded-full bg-[#BFDBFE] text-[#475569] text-xs font-semibold shadow-xs">
                                                Stok Habis
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-0.5 mb-2">
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-lg font-bold text-[#475569] tabular-nums">
                                                    Rp {{ number_format($product->harga_normal, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Eceran</span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-xs font-semibold text-[#64748B] tabular-nums">
                                                    Rp {{ number_format($product->harga_reseller, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Reseller</span>
                                            </div>
                                        </div>

                                        <header class="mb-4">
                                            <h3 class="text-sm sm:text-base font-bold text-[#475569]">
                                                {{ $product->nama_produk }}
                                            </h3>
                                            <p class="text-xs text-[#64748B] mt-0.5">{{ $product->lokasi_penyimpanan }} •
                                                {{ $product->kode_sku }}
                                            </p>
                                        </header>
                                    </div>

                                    <footer>
                                        <button type="button" disabled
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#BFDBFE]/70 text-[#475569] text-sm font-semibold cursor-not-allowed">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                            </svg>
                                            <span>Stok Habis</span>
                                        </button>
                                    </footer>
                                </article>
                            @endforeach
                        @else
                            @foreach ($fallbackOutOfStock as $item)
                                <article
                                    class="flex flex-col justify-between bg-white rounded-2xl border border-[#CBD5E1] p-4 h-full">
                                    <div>
                                        <div class="relative mb-3 overflow-hidden rounded-xl bg-[#EFF6FF] aspect-[4/3]">
                                            <img src="{{ $item['image'] }}" alt="{{ $item['nama'] }}"
                                                class="w-full h-full object-cover grayscale opacity-60">
                                            <span
                                                class="absolute top-2.5 right-2.5 inline-flex items-center px-3.5 py-1 rounded-full bg-[#BFDBFE] text-[#475569] text-xs font-semibold shadow-xs">
                                                Stok Habis
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-0.5 mb-2">
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-lg font-bold text-[#475569] tabular-nums">
                                                    Rp {{ number_format($item['normal'], 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Eceran</span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-xs font-semibold text-[#64748B] tabular-nums">
                                                    Rp {{ number_format($item['reseller'], 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs text-[#64748B]">Reseller</span>
                                            </div>
                                        </div>

                                        <header class="mb-4">
                                            <h3 class="text-sm sm:text-base font-bold text-[#475569]">{{ $item['nama'] }}</h3>
                                            <p class="text-xs text-[#64748B] mt-0.5">{{ $item['meta'] }}</p>
                                        </header>
                                    </div>

                                    <footer>
                                        <button type="button" disabled
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#BFDBFE]/70 text-[#475569] text-sm font-semibold cursor-not-allowed">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                            </svg>
                                            <span>Stok Habis</span>
                                        </button>
                                    </footer>
                                </article>
                            @endforeach
                        @endif
                    </div>
                </div>
            </section>
        </main>

        {{-- 9. Full Storefront Footer --}}
        @include('customer.partials.footer', ['activePage' => 'catalog', 'categories' => $categories])
    </div>

    {{-- 10. Fixed Floating WhatsApp Button --}}
    <button id="floating-wa-btn" type="button" aria-label="Pesan cepat lewat WhatsApp"
        class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-30 inline-flex items-center gap-2 px-4 py-3 sm:px-5 sm:py-3.5 rounded-full bg-[#25D366] text-white shadow-xl hover:opacity-95 hover:scale-105 transition-transform font-semibold text-sm">
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path
                d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.75-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.41-.07.65.5.24.58.82 2.01.89 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.45.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
        </svg>
        <span>Chat WhatsApp</span>
    </button>

    {{-- 11. Product Detail Modal (Closed by Default — Clean No Scrollbar) --}}
    <div id="product-detail-modal"
        class="fixed inset-0 z-50 bg-[#0F172A]/50 hidden items-center justify-center p-4 sm:p-5">
        <div role="dialog" aria-modal="true" aria-labelledby="detail-modal-title"
            class="relative w-full max-w-xl max-h-[94vh] overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden bg-white rounded-2xl border border-[#CBD5E1] shadow-2xl flex flex-col">
            {{-- Top Photo + Back & Share Buttons + Category/Stock Pills --}}
            <div class="relative w-full h-44 sm:h-52 bg-[#F1F5F9] shrink-0 overflow-hidden rounded-t-2xl">
                <img id="detail-modal-img" src="" alt="" class="w-full h-full object-cover">
                <div
                    class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#0F172A]/40 to-transparent pointer-events-none">
                </div>
                <button id="close-detail-btn" type="button" aria-label="Kembali ke katalog"
                    class="absolute top-3.5 left-3.5 z-20 w-9 h-9 rounded-full bg-white/95 border border-[#CBD5E1] flex items-center justify-center text-[#0F172A] hover:bg-[#EFF6FF] shadow-sm transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <button id="share-detail-btn" type="button" aria-label="Bagikan tautan produk"
                    class="absolute top-3.5 right-3.5 z-20 w-9 h-9 rounded-full bg-white/95 border border-[#CBD5E1] flex items-center justify-center text-[#0F172A] hover:bg-[#EFF6FF] shadow-sm transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                    </svg>
                </button>
                <span id="detail-share-toast"
                    class="hidden absolute top-14 right-3.5 z-20 px-3 py-1 rounded-full bg-[#0F172A] text-white text-xs font-semibold shadow-md">
                    Tautan produk disalin!
                </span>

                <div class="absolute bottom-3 left-4 right-4 z-10 flex flex-wrap items-center gap-2">
                    <span id="detail-modal-category"
                        class="inline-flex items-center px-3.5 py-1 rounded-full bg-white/95 text-[#2563EB] text-xs font-semibold shadow-xs">Kategori</span>
                    <span id="detail-modal-stock"
                        class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-xs font-semibold shadow-xs tabular-nums">Stok:
                        0</span>
                    <span id="detail-modal-bestseller"
                        class="hidden inline-flex items-center gap-1 px-3.5 py-1 rounded-full bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] text-white text-xs font-semibold shadow-xs">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M12 2.25l2.92 5.92 6.53.95-4.72 4.6 1.11 6.51L12 17.16l-5.84 3.07 1.11-6.51-4.72-4.6 6.53-.95L12 2.25z" />
                        </svg>
                        <span>Terlaris</span>
                    </span>
                </div>
            </div>

            {{-- Bottom Info Content --}}
            <div class="p-5 sm:p-6 flex flex-col gap-3.5">
                <div class="flex flex-col gap-3">
                    {{-- Price First & Largest --}}
                    <div class="flex flex-col gap-0.5">
                        <div class="flex items-baseline gap-2.5">
                            <span id="detail-modal-retail"
                                class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#2563EB] tabular-nums">Rp
                                0</span>
                            <span class="text-sm text-[#64748B]">Eceran</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span id="detail-modal-reseller"
                                class="text-sm sm:text-base font-bold text-[#1D4ED8] tabular-nums">Rp 0</span>
                            <span class="text-xs sm:text-sm text-[#64748B]">Reseller</span>
                        </div>
                    </div>

                    {{-- Title --}}
                    <div>
                        <h2 id="detail-modal-title" class="text-lg sm:text-xl font-bold text-[#0F172A]">Nama Produk</h2>
                    </div>

                    {{-- Description & Ice-Blue Serving/Storage Tip --}}
                    <p id="detail-modal-desc" class="text-sm text-[#475569] leading-relaxed">
                        Deskripsi produk.
                    </p>
                    <div
                        class="flex items-start gap-2.5 p-3 rounded-xl bg-[#EFF6FF] border border-[#DBEAFE] text-xs sm:text-sm text-[#1E3A8A]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#2563EB] shrink-0 mt-0.5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v18m0-18-3 3m3-3 3 3m-3 15-3-3m3 3 3-3M3 12h18m-18 0 3-3m-3 3 3 3m15-3-3-3m3 3-3 3" />
                        </svg>
                        <span id="detail-modal-tip" class="leading-relaxed">Simpan di freezer suhu -18°C agar kualitas
                            tetap terjaga.</span>
                    </div>
                </div>

                {{-- Quantity Stepper, Subtotal Row, + Keranjang & Pesan Sekarang --}}
                <div class="flex flex-col gap-3 pt-3.5 border-t border-[#CBD5E1]">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-semibold text-[#0F172A]">Jumlah Pesanan</span>
                        <div
                            class="inline-flex items-center gap-2.5 rounded-full border border-[#CBD5E1] bg-white p-1.5 shrink-0">
                            <button id="detail-qty-minus" type="button" aria-label="Kurangi jumlah"
                                class="w-8 h-8 rounded-full bg-[#DBEAFE] text-[#1E3A8A] hover:bg-[#BFDBFE] flex items-center justify-center font-bold text-base transition-colors">-</button>
                            <span id="detail-qty-val"
                                class="w-8 text-center font-bold text-base text-[#0F172A] tabular-nums">1</span>
                            <button id="detail-qty-plus" type="button" aria-label="Tambah jumlah"
                                class="w-8 h-8 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] flex items-center justify-center font-bold text-base shadow-xs transition-colors">+</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 py-1">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="text-base font-semibold text-[#475569] whitespace-nowrap">Total Harga</span>
                            <span id="detail-total-tier"
                                class="px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-xs font-semibold whitespace-nowrap">Harga
                                Eceran</span>
                        </div>
                        <span id="detail-modal-total"
                            class="text-xl sm:text-2xl font-extrabold text-[#2563EB] tabular-nums whitespace-nowrap shrink-0">Rp
                            0</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button id="detail-add-cart-btn" type="button"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#2563EB] text-white hover:bg-[#1D4ED8] text-sm font-semibold transition-colors shadow-xs">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                            </svg>
                            <span>+ Keranjang</span>
                        </button>
                        <button id="detail-order-wa-btn" type="button"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#25D366] text-white hover:opacity-95 text-sm font-semibold transition-opacity shadow-xs">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.75-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.41-.07.65.5.24.58.82 2.01.89 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.45.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                            </svg>
                            <span>Pesan Sekarang</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const products = @json($richProductMap);
            const storeWaNumber = '6281288904410';
            const CART_STORAGE_KEY = 'froshelf_cart';

            const cart = new Map();
            try {
                const saved = localStorage.getItem(CART_STORAGE_KEY);
                if (saved) {
                    const parsed = JSON.parse(saved);
                    Object.entries(parsed || {}).forEach(([id, qty]) => {
                        const q = parseInt(qty, 10) || 0;
                        if (products[id] && products[id].stok > 0 && q > 0) {
                            cart.set(String(id), Math.min(q, products[id].stok));
                        }
                    });
                }
            } catch (_) { }

            function saveCart() {
                try {
                    const obj = {};
                    cart.forEach((qty, id) => {
                        if (qty > 0) obj[id] = qty;
                    });
                    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(obj));
                } catch (_) { }
            }

            let activeCategory = 'all';
            let searchQuery = '';
            let activeDetailProductId = null;
            let activeDetailQty = 1;

            const $ = (id) => document.getElementById(id);
            const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            const unitPrice = (id) => products[id]?.normal ?? 0;

            // Product Detail Modal
            const detailModal = $('product-detail-modal');
            function updateDetailModalTotal() {
                if (!activeDetailProductId || !products[activeDetailProductId]) return;
                const p = products[activeDetailProductId];
                const totalEl = $('detail-modal-total');
                const tierEl = $('detail-total-tier');
                if (totalEl) totalEl.textContent = rp(unitPrice(p.id) * activeDetailQty);
                if (tierEl) tierEl.textContent = 'Harga Eceran';
            }

            function openProductDetailModal(id) {
                const p = products[id];
                if (!p || !detailModal) return;
                activeDetailProductId = String(p.id);
                activeDetailQty = 1;

                $('detail-modal-img').src = p.image;
                $('detail-modal-img').alt = p.nama;
                $('detail-modal-category').textContent = p.kategori;
                $('detail-modal-stock').textContent = `Stok: ${p.stok}`;
                $('detail-modal-retail').textContent = rp(p.normal);
                $('detail-modal-reseller').textContent = rp(p.reseller);
                $('detail-modal-title').textContent = p.nama;
                $('detail-modal-desc').textContent = p.desc || '';
                $('detail-modal-tip').textContent = p.tip || 'Simpan di freezer -18°C.';
                $('detail-qty-val').textContent = '1';
                $('detail-modal-bestseller')?.classList.toggle('hidden', !p.bestseller);
                updateDetailModalTotal();

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
            }

            function closeProductDetailModal() {
                if (!detailModal) return;
                detailModal.classList.add('hidden');
                detailModal.classList.remove('flex');
                activeDetailProductId = null;
            }

            $('share-detail-btn')?.addEventListener('click', async () => {
                const p = activeDetailProductId ? products[activeDetailProductId] : null;
                const baseUrl = window.location.href.split('?')[0].split('#')[0];
                const shareUrl = activeDetailProductId ? `${baseUrl}?produk=${encodeURIComponent(activeDetailProductId)}` : baseUrl;
                const shareTitle = p ? `${p.nama} — Frozen Shelly` : 'Frozen Shelly';
                if (navigator.share) {
                    try {
                        await navigator.share({ title: shareTitle, url: shareUrl });
                        return;
                    } catch (err) {
                        if (err && err.name === 'AbortError') return;
                    }
                }
                try {
                    await navigator.clipboard.writeText(shareUrl);
                } catch (_) { }
                const toast = $('detail-share-toast');
                if (toast) {
                    toast.classList.remove('hidden');
                    setTimeout(() => toast.classList.add('hidden'), 2000);
                }
            });

            $('close-detail-btn')?.addEventListener('click', closeProductDetailModal);
            detailModal?.addEventListener('click', (e) => {
                if (e.target === detailModal) closeProductDetailModal();
            });
            $('detail-qty-minus')?.addEventListener('click', () => {
                if (activeDetailQty > 1) {
                    activeDetailQty -= 1;
                    $('detail-qty-val').textContent = String(activeDetailQty);
                    updateDetailModalTotal();
                }
            });
            $('detail-qty-plus')?.addEventListener('click', () => {
                const p = activeDetailProductId ? products[activeDetailProductId] : null;
                if (!p || activeDetailQty < p.stok) {
                    activeDetailQty += 1;
                    $('detail-qty-val').textContent = String(activeDetailQty);
                    updateDetailModalTotal();
                }
            });
            $('detail-add-cart-btn')?.addEventListener('click', () => {
                const id = activeDetailProductId;
                if (!id || !products[id] || products[id].stok <= 0) return;
                cart.set(id, Math.min((cart.get(id) || 0) + activeDetailQty, products[id].stok));
                saveCart();
                renderCartUI();
                closeProductDetailModal();
            });
            $('detail-order-wa-btn')?.addEventListener('click', () => {
                const p = activeDetailProductId ? products[activeDetailProductId] : null;
                if (!p) return;
                const total = unitPrice(p.id) * activeDetailQty;
                const msg = `Halo Frozen Shelly, saya mau pesan:\n- ${p.nama} (${activeDetailQty}x) = ${rp(total)}\n\nMohon info ketersediaan & pengirimannya ya. Terima kasih!`;
                window.open(`https://wa.me/${storeWaNumber}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeProductDetailModal();
            });

            function filterCatalog() {
                let visibleCount = 0;
                document.querySelectorAll('[data-product-card]').forEach((card) => {
                    const name = card.getAttribute('data-name') || '';
                    const category = card.getAttribute('data-category') || '';
                    const matchesCat = activeCategory === 'all' || category === activeCategory;
                    const matchesSearch = searchQuery === '' || name.includes(searchQuery);
                    const visible = matchesCat && matchesSearch;
                    card.classList.toggle('hidden', !visible);
                    if (visible && card.closest('#catalog-grid')) visibleCount++;
                });
                $('catalog-empty')?.classList.toggle('hidden', visibleCount > 0 || Object.keys(products).length === 0);
                const label = $('catalog-count-label');
                if (label) label.textContent = `Menampilkan ${visibleCount} produk`;
            }

            function renderCardButtons() {
                document.querySelectorAll('[data-card-action]').forEach((wrap) => {
                    const id = wrap.getAttribute('data-card-action');
                    const p = id ? products[id] : null;
                    if (!p) return;

                    const qty = cart.get(id) || 0;
                    const stokHabis = p.stok <= 0;

                    if (qty > 0) {
                        wrap.innerHTML = `
                        <div class="flex items-center justify-between rounded-full bg-[#EFF6FF] border border-[#BFDBFE] p-1 text-[#0F172A]">
                            <button type="button" data-cart-dec="${id}" aria-label="Kurangi jumlah"
                                    class="flex h-8 w-9 items-center justify-center rounded-full bg-[#DBEAFE] text-[#1E3A8A] text-sm font-bold hover:bg-[#BFDBFE] transition-colors">-</button>
                            <span class="text-sm font-bold tabular-nums">${qty}</span>
                            <button type="button" data-cart-inc="${id}" aria-label="Tambah jumlah" ${qty >= p.stok ? 'disabled' : ''}
                                    class="flex h-8 w-9 items-center justify-center rounded-full bg-[#2563EB] text-white text-sm font-bold hover:bg-[#1D4ED8] transition-colors disabled:opacity-40">+</button>
                        </div>
                    `;
                    } else {
                        wrap.innerHTML = `
                        <button type="button" data-add-cart="${id}" ${stokHabis ? 'disabled' : ''}
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold transition-colors ${stokHabis ? 'cursor-not-allowed bg-[#E2E8F0] text-[#475569]' : 'bg-[#2563EB] text-white hover:bg-[#1D4ED8]'}">
                            <span>${stokHabis ? 'Stok Habis' : '+ Keranjang'}</span>
                        </button>
                    `;
                    }
                });
            }

            function renderCartUI() {
                let totalQty = 0;
                cart.forEach((qty) => { totalQty += qty; });
                const headerBadge = $('header-cart-badge');
                if (headerBadge) headerBadge.textContent = String(totalQty);
                renderCardButtons();
            }

            function selectCategoryChip(catId) {
                activeCategory = catId || 'all';
                document.querySelectorAll('.category-chip').forEach((btn) => {
                    const isActive = (btn.getAttribute('data-cat-filter') || 'all') === activeCategory;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    if (isActive) {
                        btn.className = 'category-chip inline-flex items-center gap-2 pl-2.5 pr-4 py-1.5 rounded-full bg-[#2563EB] text-white shadow-sm shrink-0 text-xs sm:text-sm font-semibold transition-colors';
                    } else {
                        btn.className = 'category-chip inline-flex items-center gap-2 pl-2.5 pr-4 py-1.5 rounded-full bg-white text-[#0F172A] border border-[#CBD5E1] hover:bg-[#EFF6FF] hover:text-[#2563EB] shrink-0 text-xs sm:text-sm font-semibold transition-colors';
                    }
                });
                filterCatalog();
            }

            document.querySelectorAll('[data-cat-filter]').forEach((btn) => {
                btn.addEventListener('click', () => selectCategoryChip(btn.getAttribute('data-cat-filter')));
            });

            document.querySelectorAll('[data-footer-cat]').forEach((link) => {
                link.addEventListener('click', () => selectCategoryChip(link.getAttribute('data-footer-cat')));
            });

            document.querySelectorAll('[data-catalog-search]').forEach((input) => {
                input.addEventListener('input', (e) => {
                    const val = e.target.value || '';
                    document.querySelectorAll('[data-catalog-search]').forEach((other) => {
                        if (other !== e.target) other.value = val;
                    });
                    searchQuery = val.trim().toLowerCase();
                    filterCatalog();
                });
            });

            $('catalog-search-form')?.addEventListener('submit', (e) => {
                e.preventDefault();
                searchQuery = ($('catalog-search-input')?.value || '').trim().toLowerCase();
                filterCatalog();
                $('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });

            $('floating-wa-btn')?.addEventListener('click', () => {
                const lines = [];
                let total = 0;
                cart.forEach((qty, id) => {
                    const p = products[id];
                    if (p) {
                        const sub = unitPrice(id) * qty;
                        total += sub;
                        lines.push(`- ${p.nama} (${qty}x) = ${rp(sub)}`);
                    }
                });
                const msg = lines.length
                    ? `Halo Frozen Shelly, saya mau pesan:\n\n${lines.join('\n')}\n\nEstimasi Total: ${rp(total)}`
                    : 'Halo Frozen Shelly, saya mau tanya ketersediaan stok & cara pesan ya.';
                window.open(`https://wa.me/${storeWaNumber}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
            });

            document.addEventListener('click', (e) => {
                const addBtn = e.target.closest('[data-add-cart]');
                const incBtn = e.target.closest('[data-cart-inc]');
                const decBtn = e.target.closest('[data-cart-dec]');

                if (addBtn) {
                    e.stopPropagation();
                    const id = addBtn.getAttribute('data-add-cart');
                    if (id && products[id] && products[id].stok > 0) {
                        cart.set(id, Math.min((cart.get(id) || 0) + 1, products[id].stok));
                        saveCart();
                        renderCartUI();
                    }
                    return;
                }
                if (incBtn) {
                    e.stopPropagation();
                    const id = incBtn.getAttribute('data-cart-inc');
                    if (id && products[id]) {
                        cart.set(id, Math.min((cart.get(id) || 0) + 1, products[id].stok));
                        saveCart();
                        renderCartUI();
                    }
                    return;
                }
                if (decBtn) {
                    e.stopPropagation();
                    const id = decBtn.getAttribute('data-cart-dec');
                    if (id) {
                        const next = (cart.get(id) || 0) - 1;
                        if (next <= 0) cart.delete(id);
                        else cart.set(id, next);
                        saveCart();
                        renderCartUI();
                    }
                    return;
                }

                const card = e.target.closest('article[data-product-id]');
                if (card) {
                    openProductDetailModal(card.getAttribute('data-product-id'));
                }
            });

            renderCartUI();
        })();
    </script>
</body>

</html>
