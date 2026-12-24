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
<body class="min-h-screen overflow-x-hidden bg-[#F7F8FC] text-[#0F172A] font-sans antialiased">
    @include('customer.partials.navbar', ['activePage' => 'track'])

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-7 space-y-5">
        <section class="rounded-2xl border border-[#CBD5E1]/80 bg-white p-5 sm:p-6 shadow-xs">
            <h1 class="text-xl font-bold tracking-[-0.02em] text-slate-900">Cek Status &amp; Riwayat Pesanan</h1>
            <p class="mt-1 text-sm text-slate-500">
                Masukkan <strong>Nomor WhatsApp</strong> untuk melihat semua riwayat pesanan, atau masukkan Nomor Invoice (<code class="font-mono text-slate-700">FS-...</code>) / Kode Pick-Up (<code class="font-mono text-slate-700">PK-...</code>).
            </p>

            <form method="GET" action="{{ route('customer.order.track') }}" class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                <label for="kode" class="sr-only">Nomor WhatsApp, Nomor Invoice, atau Kode Pick-Up</label>
                <input id="kode"
                       name="kode"
                       type="text"
                       value="{{ $kode }}"
                       required
                       placeholder="Contoh: 0813... atau FS-... atau PK-..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-2 focus:ring-blue-600/15 focus:outline-none">
                <button type="submit"
                        class="rounded-xl bg-[#2563EB] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1D4ED8]">
                    Cari Pesanan
                </button>
            </form>
        </section>

        @if ($notFound)
            <div class="rounded-xl bg-[#FFE4E6] px-4 py-3 text-sm text-[#93000A]">
                Pesanan dengan kata kunci <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali Nomor WhatsApp atau kode bukti Anda.
            </div>
        @endif

        @if ($transaction)
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-mono text-slate-500">{{ $transaction->nomor_transaksi }} · {{ $transaction->created_at?->format('d M Y, H:i') }} WIB</p>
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
                        Buka Nota Digital &amp; QR →
                    </a>
                </div>
            </section>
        @endif

        @if (isset($historyTransactions) && $historyTransactions->isNotEmpty())
            <section class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">Riwayat Pesanan ({{ $historyTransactions->count() }})</h2>
                    <span class="text-xs text-slate-500">Terbaru di atas</span>
                </div>
                @foreach ($historyTransactions as $item)
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-mono text-slate-500">{{ $item->nomor_transaksi }} · {{ $item->created_at?->format('d M Y, H:i') }} WIB</p>
                                <p class="text-sm font-bold text-slate-900">{{ $item->nama_pemesan ?? 'Pelanggan' }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->statusBadgeClass() }}">
                                {{ $item->statusLabel() }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-sm">
                            <span class="text-slate-600 tabular-nums">
                                {{ $item->details->count() }} item · <strong class="text-slate-900">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong>
                            </span>
                            <a href="{{ route('customer.order.receipt', ['nomor_transaksi' => $item->nomor_transaksi]) }}"
                               class="text-xs font-semibold text-[#2563EB] hover:text-blue-800">
                                Lihat Nota Digital →
                            </a>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
            </div>

            {{-- Right Column: Riwayat Otomatis dari Browser Pelanggan --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24">
                <section id="local-history-section" class="hidden rounded-2xl border border-[#CBD5E1]/80 bg-white p-5 sm:p-6 space-y-3 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-[#0F172A]">Riwayat di Perangkat Ini</h2>
                        <button type="button" id="clear-local-history-btn" class="text-xs font-medium text-slate-400 hover:text-rose-600">
                            Bersihkan
                        </button>
                    </div>
                    <div id="local-history-list" class="space-y-2.5"></div>
                </section>
            </aside>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const section = document.getElementById('local-history-section');
            const listEl = document.getElementById('local-history-list');
            const clearBtn = document.getElementById('clear-local-history-btn');
            const receiptBaseUrl = @json(url('/order/bukti'));

            const renderLocalHistory = () => {
                let items = [];
                try {
                    items = JSON.parse(localStorage.getItem('froshelf_order_history') || '[]');
                } catch (_) {
                    items = [];
                }

                if (!Array.isArray(items) || items.length === 0) {
                    section?.classList.add('hidden');
                    return;
                }

                section?.classList.remove('hidden');
                listEl.innerHTML = items.map((item) => `
                    <a href="${receiptBaseUrl}/${encodeURIComponent(item.nomor_transaksi)}"
                       class="block rounded-2xl border border-slate-200/80 bg-white p-4 hover:border-[#2563EB] transition-colors">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-mono text-slate-500">${item.nomor_transaksi} · ${item.tanggal || ''}</p>
                                <p class="text-sm font-bold text-slate-900">${item.nama_pemesan || 'Pelanggan'}</p>
                            </div>
                            <span class="rounded-full bg-[#EFF6FF] px-3 py-1 text-xs font-semibold text-[#1D4ED8]">
                                ${item.status_label || 'Lihat Status'}
                            </span>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between text-xs text-slate-600">
                            <span class="tabular-nums font-semibold text-slate-900">${item.total_formatted || ''}</span>
                            <span class="font-semibold text-[#2563EB]">Buka Nota Digital →</span>
                        </div>
                    </a>
                `).join('');
            };

            clearBtn?.addEventListener('click', () => {
                try { localStorage.removeItem('froshelf_order_history'); } catch (_) {}
                renderLocalHistory();
            });

            renderLocalHistory();

            try {
                const cart = JSON.parse(localStorage.getItem('froshelf_cart') || '{}');
                const count = Object.values(cart).reduce((sum, qty) => sum + (parseInt(qty, 10) || 0), 0);
                const badge = document.getElementById('header-cart-badge');
                if (badge) badge.textContent = String(count);
            } catch (_) {}
        });
    </script>
</body>
</html>
