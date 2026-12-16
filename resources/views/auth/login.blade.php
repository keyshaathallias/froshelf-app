<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk ke FroShelf — Login Staf &amp; Pemilik</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-tertiary-container text-light-on-background font-body antialiased selection:bg-light-surface-container-high selection:text-light-primary">
  <div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-b from-light-tertiary-container via-light-surface-container to-ice-tint flex flex-col items-center justify-center px-6 py-10">

    <!-- Light-Blue Background Snowflake Effects -->
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
      <span class="material-symbols-outlined absolute top-8 left-10 text-display-lg text-light-surface-container-lowest/50 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-24 left-40 text-headline-md text-light-primary/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-14 left-[26%] text-headline-sm text-periwinkle/20 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-44 left-16 text-headline-lg text-light-primary/10 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-64 left-52 text-headline-sm text-light-primary-container/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-36 left-[28%] text-headline-md text-light-surface-container-lowest/45 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-10 left-[42%] text-headline-sm text-light-primary/10 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-12 right-[40%] text-headline-md text-periwinkle/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-10 right-14 text-display-lg text-light-surface-container-lowest/50 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-28 right-44 text-headline-md text-periwinkle/20 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-16 right-[26%] text-headline-sm text-light-primary/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-48 right-20 text-headline-lg text-light-primary/10 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-64 right-56 text-headline-sm text-light-primary-container/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-36 right-[29%] text-headline-md text-light-surface-container-lowest/45 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-72 left-10 text-headline-md text-periwinkle/15 select-none">ac_unit</span>
      <span class="material-symbols-outlined absolute top-72 right-12 text-headline-md text-light-primary/15 select-none">ac_unit</span>
    </div>

    <!-- Banner-Style Food Cutouts Distributed Along the Half-Round Curve -->
    <div class="pointer-events-none absolute inset-x-0 bottom-[260px] sm:bottom-[285px] z-[5] max-w-[1440px] mx-auto hidden md:block" aria-hidden="true">
    <img src="{{ asset('images/storefront/cat_nugget_sosis_nobg.png') }}" alt="Nugget ayam dan sosis bakar Frozen Shelly" class="absolute -left-2 -bottom-12 w-60 lg:w-68 h-auto object-contain drop-shadow-md -rotate-6">
    <img src="{{ asset('images/storefront/hero_promo_nobg.png') }}" alt="Paket produk Frozen Shelly lengkap" class="absolute left-[10%] bottom-4 w-80 lg:w-[360px] h-auto object-contain drop-shadow-lg -rotate-2">
    <img src="{{ asset('images/storefront/cat_bakso_ikan_nobg.png') }}" alt="Bakso sapi dan otak-otak Frozen Shelly" class="absolute left-[26%] bottom-16 w-56 lg:w-64 h-auto object-contain drop-shadow-md rotate-3">
    <img src="{{ asset('images/storefront/cat_kentang_camilan_nobg.png') }}" alt="Dimsum siomay dan kentang goreng Frozen Shelly" class="absolute right-[26%] bottom-16 w-56 lg:w-64 h-auto object-contain drop-shadow-md -rotate-3">
    <img src="{{ asset('images/storefront/terlaris_cluster_nobg.png') }}" alt="Produk terlaris Frozen Shelly" class="absolute right-[9%] bottom-4 w-80 lg:w-[360px] h-auto object-contain drop-shadow-lg rotate-2">
    <img src="{{ asset('images/storefront/cat_saus_bumbu_nobg.png') }}" alt="Saus sambal dan bumbu Frozen Shelly" class="absolute right-0 -bottom-10 w-48 lg:w-56 h-auto object-contain drop-shadow-md rotate-6">
    </div>

    <!-- Bottom Half-Round Curved Arch -->
    <div class="pointer-events -none absolute inset-x-0 bottom-0 h-[44vh] min-h-[340px] z-10" aria-hidden="true">
      <svg class="w-full h-full block" viewBox="0 0 1440 420" preserveAspectRatio="none">
        <defs>
          <linearGradient id="halfRoundBlueGrad" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#1E3A8A"></stop>
            <stop offset="50%" stop-color="#1D4ED8"></stop>
            <stop offset="100%" stop-color="#3B82F6"></stop>
          </linearGradient>
        </defs>
        <path d="M0,190 C360,-20 1080,-20 1440,190 L1440,420 L0,420 Z" fill="url(#halfRoundBlueGrad)"></path>
      </svg>
    </div>

    <!-- Centered Floating White Login Card -->
    <main class="relative z-20 w-full max-w-[490px] bg-light-surface-container-lowest text-light-on-surface rounded-2xl shadow-2xl border border-light-outline-variant px-8 py-9 sm:px-11 sm:py-10 flex flex-col gap-6">

      <!-- Top-Left Back Button inside Card -->
      <a href="{{ url('/') }}" aria-label="Kembali ke Katalog" class="absolute top-6 left-6 w-10 h-10 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface hover:text-light-primary hover:bg-light-surface-container flex items-center justify-center transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
      </a>

      <!-- Card Header -->
      <div class="flex flex-col items-center text-center gap-3 pt-1">
        <div class="w-12 h-12 rounded-full bg-light-surface-container border border-light-tertiary-container flex items-center justify-center shadow-sm">
          <img src="{{ asset('images/logo-shelly-icon.png') }}" alt="Logo Frozen Shelly" class="w-8 h-8 object-contain">
        </div>
        <div class="flex flex-col gap-1">
          <h1 class="font-headline text-headline-md text-light-on-surface">
            Masuk ke FroShelf
          </h1>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Akses Kasir &amp; Manajemen Stok UMKM Frozen Shelly
          </p>
        </div>
      </div>

      <!-- Status / Session Alerts -->
      @if (session('status'))
        <div class="rounded-xl px-4 py-2.5 text-body-sm font-body text-center bg-light-surface-container border border-light-tertiary-container text-light-on-tertiary-container">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="rounded-xl px-4 py-3 text-body-sm font-body bg-light-error-container border border-light-error/30 text-light-on-error-container">
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Laravel Login Form -->
      <form id="froshelf-login-form" method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
        @csrf

        <!-- Email -->
        <div class="flex flex-col gap-1.5">
          <label for="froshelf-email" class="font-label text-label-md text-light-on-surface pl-2">
            Email
          </label>
          <div class="relative flex items-center">
            <input
              id="froshelf-email"
              name="email"
              type="email"
              value="{{ old('email') }}"
              autocomplete="email"
              placeholder="nama@froshelf.test"
              required
              autofocus
              class="w-full rounded-full border @error('email') border-light-error bg-light-error-container/20 @else border-light-outline-variant bg-light-surface-container-low @enderror pl-5 pr-12 py-3 text-body-md font-body text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
            >
            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute right-4 pointer-events-none" aria-hidden="true">mail</span>
          </div>
          @error('email')
            <p class="text-body-sm text-light-error pl-2">{{ $message }}</p>
          @enderror
        </div>

        <!-- Kata Sandi -->
        <div class="flex flex-col gap-1.5">
          <label for="froshelf-password" class="font-label text-label-md text-light-on-surface pl-2">
            Kata Sandi
          </label>
          <div class="relative flex items-center">
            <input
              id="froshelf-password"
              name="password"
              type="password"
              autocomplete="current-password"
              placeholder="Masukkan kata sandi"
              required
              class="w-full rounded-full border @error('password') border-light-error bg-light-error-container/20 @else border-light-outline-variant bg-light-surface-container-low @enderror pl-5 pr-12 py-3 text-body-md font-body text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
            >
            <button id="froshelf-toggle-pw" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2.5 w-8 h-8 rounded-full flex items-center justify-center text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container transition-colors">
              <span id="froshelf-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
            </button>
          </div>
          @error('password')
            <p class="text-body-sm text-light-error pl-2">{{ $message }}</p>
          @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center px-1 pt-0.5">
          <label class="inline-flex items-center gap-2 cursor-pointer select-none">
            <input
              id="froshelf-remember"
              name="remember"
              type="checkbox"
              {{ old('remember') ? 'checked' : '' }}
              class="w-4 h-4 rounded-sm border-light-outline-variant bg-light-surface-container-lowest text-light-primary focus:ring-light-primary"
            >
            <span class="font-body text-body-sm text-light-on-surface-variant">Ingat saya</span>
          </label>
        </div>

        <!-- Primary Royal-Blue CTA Button -->
        <button id="froshelf-submit-btn" type="submit" class="w-full min-h-[48px] mt-1 inline-flex items-center justify-center px-6 py-3 rounded-full bg-light-primary text-light-on-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors shadow-sm cursor-pointer">
          <span class="font-label text-label-lg">Masuk</span>
        </button>
      </form>

      <!-- Subtle Demo Login Footer inside Card -->
      <div class="pt-4 border-t border-light-outline-variant flex flex-col items-center gap-1.5 text-center">
        <span class="font-label text-label-sm text-light-on-surface-variant">
          Akun Demo (sandi: password)
        </span>
        <div class="flex flex-wrap items-center justify-center gap-2 text-body-sm text-light-primary">
          <button type="button" data-demo-email="pemilik@froshelf.test" class="demo-fill-btn underline decoration-light-primary/50 hover:text-light-primary-container transition-colors cursor-pointer">
            Pemilik: pemilik@froshelf.test
          </button>
          <span aria-hidden="true" class="text-light-outline">&bull;</span>
          <button type="button" data-demo-email="staf@froshelf.test" class="demo-fill-btn underline decoration-light-primary/50 hover:text-light-primary-container transition-colors cursor-pointer">
            Staf: staf@froshelf.test
          </button>
        </div>
      </div>

    </main>
  </div>

  <script>
    const emailEl = document.getElementById('froshelf-email');
    const pwEl = document.getElementById('froshelf-password');
    const toggleBtn = document.getElementById('froshelf-toggle-pw');
    const toggleIcon = document.getElementById('froshelf-toggle-icon');

    toggleBtn.addEventListener('click', () => {
      const hidden = pwEl.type === 'password';
      pwEl.type = hidden ? 'text' : 'password';
      toggleIcon.textContent = hidden ? 'visibility' : 'lock';
      toggleBtn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        emailEl.value = btn.getAttribute('data-demo-email');
        pwEl.value = 'password';
        emailEl.focus();
      });
    });
  </script>
</body>
</html>
 