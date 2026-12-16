@php
    $user = auth()->user();
    $isPemilik = $user && $user->isPemilik();

    $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulanIndo = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $now = now();
    $tanggalHariIni = $hariIndo[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bulanIndo[$now->month] . ' ' . $now->year;

    $utamaNav = [];
    if ($isPemilik) {
        $utamaNav[] = ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'icon' => 'dashboard'];
    }
    $utamaNav[] = ['label' => 'Kasir & Transaksi', 'route' => 'transactions.index', 'active' => request()->routeIs('transactions.*'), 'icon' => 'transactions'];
    $utamaNav[] = ['label' => 'Produk & Stok', 'route' => 'products.index', 'active' => request()->routeIs('products.*'), 'icon' => 'products'];

    $dataTokoNav = [];
    if ($isPemilik) {
        $dataTokoNav = [
            ['label' => 'Kategori', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*'), 'icon' => 'categories'],
            ['label' => 'Supplier', 'route' => 'suppliers.index', 'active' => request()->routeIs('suppliers.*'), 'icon' => 'suppliers'],
            ['label' => 'Pelanggan', 'route' => 'customers.index', 'active' => request()->routeIs('customers.*'), 'icon' => 'customers'],
            ['label' => 'Rekap Laporan', 'route' => 'reports.index', 'active' => request()->routeIs('reports.*'), 'icon' => 'reports'],
        ];
    }

    $homeRoute = $isPemilik ? route('dashboard') : route('transactions.index');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FroShelf') — FroShelf</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-shelly-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8FC] text-[#0F172A] font-sans antialiased selection:bg-[#DBEAFE] selection:text-[#2563EB]">
    {{-- Desktop Fixed Left Sidebar (256px) --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col justify-between overflow-hidden border-r border-[#E2E8F0] bg-white lg:flex"
           aria-label="Navigasi utama">
        <div class="flex flex-col">
            {{-- Brand Header --}}
            <div class="px-6 pt-5 pb-4 flex items-center justify-between gap-3">
                <a href="{{ $homeRoute }}" class="flex items-center gap-3 min-w-0 focus:outline-none">
                    <span class="w-10 h-10 rounded-[12px] bg-[#2563EB] flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[18px] text-white" aria-hidden="true">ac_unit</span>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="text-[18px] font-bold tracking-[-0.02em] text-[#0F172A] leading-none truncate">FroShelf</span>
                        <span class="text-[12px] font-normal text-[#475569] leading-none mt-1.5 truncate">Shelly Frozen</span>
                    </div>
                </a>
            </div>

            {{-- Grouped Navigation --}}
            <nav class="px-4 py-1 flex flex-col gap-4" aria-label="Menu aplikasi">
                {{-- Group 1: Utama --}}
                <div class="flex flex-col gap-1">
                    <span class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-[#475569] uppercase">Utama</span>
                    @foreach ($utamaNav as $item)
                        @php
                            $matIcon = match($item['icon']) {
                                'dashboard' => 'dashboard',
                                'transactions' => 'point_of_sale',
                                'products' => 'inventory_2',
                                default => 'circle',
                            };
                        @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($item['active']) aria-current="page" @endif
                           class="relative flex items-center gap-3 px-3.5 py-2 rounded-[12px] text-[14px] font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                            @if ($item['active'])
                                <span class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-r-full bg-[#2563EB]" aria-hidden="true"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $matIcon }}</span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- Group 2: Data Toko (Pemilik only) --}}
                @if (! empty($dataTokoNav))
                    @php
                        $masterItems = array_filter($dataTokoNav, fn ($i) => $i['icon'] !== 'reports');
                        $reportItems = array_filter($dataTokoNav, fn ($i) => $i['icon'] === 'reports');
                    @endphp
                    <div class="flex flex-col gap-1">
                        <span class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-[#475569] uppercase">Data Toko</span>
                        @foreach ($masterItems as $item)
                            @php
                                $matIcon = match($item['icon']) {
                                    'categories' => 'category',
                                    'suppliers' => 'local_shipping',
                                    'customers' => 'group',
                                    default => 'folder',
                                };
                            @endphp
                            <a href="{{ route($item['route']) }}"
                               @if($item['active']) aria-current="page" @endif
                               class="relative flex items-center gap-3 px-3.5 py-2 rounded-[12px] text-[14px] font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                                @if ($item['active'])
                                    <span class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-r-full bg-[#2563EB]" aria-hidden="true"></span>
                                @endif
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $matIcon }}</span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Group 3: Laporan & Bantuan --}}
                <div class="flex flex-col gap-1">
                    <span class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-[#475569] uppercase">{{ $isPemilik ? 'Laporan & Bantuan' : 'Bantuan' }}</span>
                    @if ($isPemilik && ! empty($reportItems))
                        @foreach ($reportItems as $item)
                            <a href="{{ route($item['route']) }}"
                               @if($item['active']) aria-current="page" @endif
                               class="relative flex items-center gap-3 px-3.5 py-2 rounded-[12px] text-[14px] font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                                @if ($item['active'])
                                    <span class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-r-full bg-[#2563EB]" aria-hidden="true"></span>
                                @endif
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">bar_chart</span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                    <a href="{{ route('guidance.index') }}"
                       @if(request()->routeIs('guidance.*')) aria-current="page" @endif
                       class="relative flex items-center gap-3 px-3.5 py-2 rounded-[12px] text-[14px] font-semibold transition-colors duration-150 {{ request()->routeIs('guidance.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                        @if (request()->routeIs('guidance.*'))
                            <span class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-r-full bg-[#2563EB]" aria-hidden="true"></span>
                        @endif
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">help_outline</span>
                        <span>Panduan Pakai</span>
                    </a>
                </div>
            </nav>
        </div>

        {{-- Bottom Profile Card --}}
        @if ($user)
            <div class="p-3.5">
                <div class="flex items-center justify-between gap-2.5 p-3 rounded-[16px] bg-[#F1F5F9] border border-[#E2E8F0]">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[14px] font-semibold flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div class="flex flex-col min-w-0">
                            <span class="text-[14px] font-semibold text-[#0F172A] truncate">{{ $user->name }}</span>
                            <span class="text-[12px] text-[#475569] leading-none mt-1 truncate">{{ $user->roleLabel() }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                title="Keluar dari FroShelf"
                                aria-label="Keluar"
                                class="w-8 h-8 rounded-[12px] flex items-center justify-center text-[#475569] hover:text-[#BA1A1A] hover:bg-[#FFDAD6]/40 transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </aside>

    {{-- Main Content Shell --}}
    <div class="flex min-h-screen flex-col lg:pl-64">
        {{-- Top Header Bar (68px) --}}
        <header class="sticky top-0 z-20 h-[68px] bg-[#F7F8FC]/95 border-b border-[#E2E8F0] px-6 lg:px-8 flex items-center justify-between gap-4 backdrop-blur-sm">
            <div class="flex min-w-0 items-center gap-3">
                {{-- Brand mark visible on mobile only --}}
                <a href="{{ $homeRoute }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#2563EB] text-white lg:hidden" aria-label="FroShelf">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">ac_unit</span>
                </a>
                <p class="truncate text-[18px] font-bold text-[#0F172A]">
                    @yield('page_title', 'FroShelf')
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-3">
                <span class="hidden md:inline-flex items-center px-3.5 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[12px] font-semibold text-[#475569] tabular-nums">
                    {{ $tanggalHariIni }}
                </span>

                {{-- Clean Pill Help Button (FR-00A) --}}
                <button type="button"
                        data-open-guidance
                        aria-expanded="false"
                        aria-controls="guidance-drawer"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[#0F172A] hover:bg-[#F1F5F9] text-[12px] font-semibold transition-colors">
                    <span class="material-symbols-outlined text-[16px] text-[#475569]" aria-hidden="true">help_outline</span>
                    <span class="hidden sm:inline">Panduan Cara Pakai</span>
                    <span class="sm:hidden">Panduan</span>
                </button>

                <a href="{{ route('customer.order') }}"
                   class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[#2563EB] hover:bg-[#EFF6FF] text-[12px] font-semibold transition-colors whitespace-nowrap">
                    <span>Katalog WA ↗</span>
                </a>
            </div>
        </header>

        {{-- Main Workspace --}}
        <main class="flex-1 px-6 pt-6 pb-24 lg:px-8 lg:pt-8 lg:pb-10">
            <div class="mx-auto max-w-[1280px] space-y-6">
                @if (session('success'))
                    <div data-dismissible
                         role="status"
                         class="flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/70 px-4 py-2.5 text-sm text-blue-900">
                        <div class="flex items-center gap-2">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#2563EB]"></span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss class="rounded p-1 text-blue-700 hover:bg-blue-100/70" aria-label="Tutup pesan">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-dismissible
                         role="alert"
                         class="flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm text-rose-900">
                        <div class="flex items-center gap-2">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-rose-600"></span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" data-dismiss class="rounded p-1 text-rose-700 hover:bg-rose-100" aria-label="Tutup pesan">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    {{-- Mobile Bottom Navigation Bar (1-thumb easy navigation untuk 360px+) --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur-sm lg:hidden"
         aria-label="Navigasi bawah mobile">
        <div class="grid h-16 grid-cols-4">
            @if ($isPemilik)
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('dashboard') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('transactions.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('transactions.*') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2Z" />
                    </svg>
                    <span>Transaksi</span>
                </a>
                <a href="{{ route('products.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('products.*') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 8-9-5-9 5m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8m-9-13v8l9 5" />
                    </svg>
                    <span>Produk</span>
                </a>
            @else
                <a href="{{ route('transactions.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('transactions.*') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2Z" />
                    </svg>
                    <span>Transaksi</span>
                </a>
                <a href="{{ route('products.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('products.*') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 8-9-5-9 5m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8m-9-13v8l9 5" />
                    </svg>
                    <span>Produk</span>
                </a>
                <a href="{{ route('guidance.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('guidance.*') ? 'text-[#2563EB] font-semibold' : 'text-slate-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>Panduan</span>
                </a>
            @endif

            <button type="button"
                    data-open-mobile-sheet
                    aria-expanded="false"
                    aria-controls="mobile-menu-sheet"
                    class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium text-slate-500 hover:text-slate-900">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>{{ $isPemilik ? 'Lainnya' : 'Akun' }}</span>
            </button>
        </div>
    </nav>

    {{-- Mobile Bottom Sheet (Menu Lainnya & Akun) --}}
    <div id="mobile-menu-backdrop"
         class="fixed inset-0 z-40 hidden bg-slate-900/35 lg:hidden"
         aria-hidden="true"></div>

    <div id="mobile-menu-sheet"
         class="fixed inset-x-0 bottom-0 z-50 translate-y-full rounded-t-2xl border-t border-slate-200 bg-white px-4 pt-3 pb-6 shadow-xl transition-transform duration-200 ease-out lg:hidden"
         aria-hidden="true"
         aria-label="Menu lainnya">
        <div class="mx-auto mb-3 h-1 w-10 rounded-full bg-slate-200" aria-hidden="true"></div>

        @if ($user)
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-semibold text-white">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->roleLabel() }} · {{ $tanggalHariIni }}</p>
                    </div>
                </div>
                <button type="button" data-close-mobile-sheet class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if ($isPemilik)
            <div class="mt-3 grid grid-cols-2 gap-2">
                @foreach ($dataTokoNav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="rounded-xl border border-slate-200/80 px-3 py-2.5 text-sm font-medium {{ $item['active'] ? 'border-blue-300 bg-blue-50/70 text-[#2563EB]' : 'text-slate-700 hover:bg-slate-50' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('guidance.index') }}"
                   class="col-span-2 rounded-xl border border-slate-200/80 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guidance.*') ? 'border-blue-300 bg-blue-50/70 text-[#2563EB]' : 'text-slate-700 hover:bg-slate-50' }}">
                    Panduan Pakai
                </a>
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit"
                    class="w-full rounded-xl border border-rose-200 bg-rose-50/60 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-100/70">
                Keluar dari FroShelf
            </button>
        </form>
    </div>

    {{-- Contextual Slide-Over Guidance Drawer (FR-00C) --}}
    @include('partials.guidance-drawer')
</body>
</html>
