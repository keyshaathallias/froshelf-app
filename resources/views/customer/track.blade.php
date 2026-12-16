<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status Pesanan — Shelly Frozen</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-shelly-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8FA] text-slate-900 font-sans antialiased">
    <header class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-2xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('customer.order') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-shelly-icon.png') }}" alt="Logo Shelly Frozen" class="h-8 w-8 object-contain">
                <span class="text-sm font-bold text-slate-900">Shelly Frozen</span>
            </a>
            <a href="{{ route('customer.order') }}"
               class="rounded-lg bg-[#2563EB] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#1D4ED8]">
                ← Kembali ke Katalog
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-2xl space-y-5 px-4 py-8 sm:px-6">
        <section class="rounded-2xl border border-slate-200/80 bg-white p-6">
            <h1 class="text-xl font-bold tracking-[-0.02em] text-slate-900">Cek Status Pesanan</h1>
            <p class="mt-1 text-sm text-slate-500">
                Masukkan Nomor Invoice (contoh: <code class="font-mono text-slate-700">FS-20261204-0001</code>) atau Kode Pick-Up (contoh: <code class="font-mono text-slate-700">PK-XXXXXX</code>).
            </p>

            <form method="GET" action="{{ route('customer.order.track') }}" class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                <label for="kode" class="sr-only">Nomor Invoice atau Kode Pick-Up</label>
                <input id="kode"
                       name="kode"
                       type="text"
                       value="{{ $kode }}"
                       required
                       placeholder="Masukkan FS-... atau PK-..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm uppercase text-slate-900 placeholder:normal-case placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/15 focus:outline-none">
                <button type="submit"
                        class="rounded-xl bg-[#2563EB] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1D4ED8]">
                    Cari Pesanan
                </button>
            </form>
        </section>

        @if ($notFound)
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                Pesanan dengan kode <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali penulisan kode bukti Anda.
            </div>
        @endif

        @if ($transaction)
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs text-slate-500">{{ $transaction->nomor_transaksi }}</p>
                        <h2 class="text-base font-bold text-slate-900">{{ $transaction->nama_pemesan ?? 'Pelanggan' }}</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $transaction->statusBadgeClass() }}">
                        {{ $transaction->statusLabel() }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 text-sm">
                    <span class="text-slate-600">
                        Total: <strong class="text-slate-900 tabular-nums">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</strong>
                        @if ($transaction->pickup_code)
                            · Kode Pick-Up: <code class="font-mono font-bold text-[#2563EB]">{{ $transaction->pickup_code }}</code>
                        @endif
                    </span>
                    <a href="{{ route('customer.order.receipt', ['nomor_transaksi' => $transaction->nomor_transaksi]) }}"
                       class="text-xs font-semibold text-[#2563EB] hover:text-blue-800">
                        Buka Bukti &amp; QR Lengkap →
                    </a>
                </div>
            </section>
        @endif
    </main>
</body>
</html>
