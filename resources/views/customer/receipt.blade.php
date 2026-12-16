@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $currentIndex = array_search($transaction->status, \App\Models\Transaction::STATUS_FLOW, true);
    $isAmbil = $transaction->metode_pengiriman === 'ambil';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Pesanan {{ $transaction->nomor_transaksi }} — Shelly Frozen</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-shelly-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8FA] text-slate-900 font-sans antialiased">
    <header class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('customer.order') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-shelly-icon.png') }}" alt="Logo Shelly Frozen" class="h-8 w-8 object-contain">
                <div class="leading-tight">
                    <span class="block text-sm font-bold text-slate-900">Shelly Frozen</span>
                    <span class="block text-[11px] text-slate-500">Bukti Pesanan Online</span>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.order.track', ['kode' => $transaction->nomor_transaksi]) }}"
                   class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Refresh Status
                </a>
                <a href="{{ route('customer.order') }}"
                   class="rounded-lg bg-[#2563EB] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#1D4ED8]">
                    Pesan Lagi
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-5 px-4 py-6 sm:px-6">
        @if (session('success'))
            <div role="status" class="flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-4 py-3 text-sm font-medium text-blue-900">
                <span class="h-2 w-2 shrink-0 rounded-full bg-[#2563EB]"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Header Invoice Card --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs font-medium text-slate-500">Nomor Invoice</p>
                    <h1 class="mt-0.5 text-xl font-bold tracking-tight text-slate-900">{{ $transaction->nomor_transaksi }}</h1>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $transaction->tanggal->format('d M Y') }} · {{ $transaction->nama_pemesan }} ({{ $transaction->nomor_wa }})
                    </p>
                </div>

                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $transaction->statusBadgeClass() }}">
                    {{ $transaction->statusLabel() }}
                </span>
            </div>

            {{-- Progress Flow --}}
            <div class="mt-4">
                <p class="mb-2.5 text-xs font-semibold text-slate-500 uppercase">Progres Pesanan</p>
                <ol class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach (\App\Models\Transaction::STATUS_FLOW as $i => $step)
                        @php $done = $currentIndex !== false && $i <= $currentIndex; @endphp
                        <li class="rounded-xl border px-3 py-2 text-center text-xs font-semibold {{ $done ? 'border-blue-200 bg-blue-50 text-[#2563EB]' : 'border-slate-200 bg-slate-50 text-slate-400' }}">
                            {{ $i + 1 }}. {{ $transaction->statusLabel($step) }}
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Pick-Up QR Verification Card (for Ambil di Toko) --}}
        @if ($isAmbil && $transaction->pickup_code)
            <section class="rounded-2xl border border-blue-200/80 bg-white p-5 text-center sm:p-6">
                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#2563EB]">
                    Ambil di Toko (Self Pick-Up)
                </span>
                <h2 class="mt-2 text-base font-bold text-slate-900">Tunjukkan Kode atau QR Ini ke Kasir</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Saat Anda tiba di toko Frozen Shelly, kasir akan memindai QR atau memasukkan kode Pick-Up di bawah untuk menyerahkan pesanan.
                </p>

                <div class="mx-auto mt-5 flex w-fit flex-col items-center rounded-2xl border border-slate-200 bg-white p-4">
                    <div data-qr-code="{{ $transaction->pickup_code }}"
                         class="flex h-44 w-44 items-center justify-center rounded-lg bg-white text-xs font-mono text-slate-400"
                         aria-label="QR Code Verifikasi Pick-Up {{ $transaction->pickup_code }}">
                        QR: {{ $transaction->pickup_code }}
                    </div>
                    <p class="mt-3 text-[11px] font-medium text-slate-400 uppercase">Kode Pick-Up</p>
                    <p class="mt-0.5 font-mono text-2xl font-bold tracking-widest text-slate-900">
                        {{ $transaction->pickup_code }}
                    </p>
                </div>

                @if ($transaction->metode_bayar === 'tunai' && $transaction->status !== 'selesai')
                    <p class="mt-4 inline-flex rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] px-3 py-1.5 text-xs font-medium text-[#1E3A8A]">
                        Pembayaran: Bayar di Toko ({{ $rp($transaction->total_harga) }}) saat mengambil barang.
                    </p>
                @endif
            </section>
        @elseif ($transaction->metode_pengiriman === 'gosend')
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6">
                <span class="inline-flex rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">
                    Pengiriman Kurir Daring (GoSend / Grab / Lalamove)
                </span>
                <dl class="mt-3 grid grid-cols-1 gap-2 text-sm sm:grid-cols-[9rem_1fr]">
                    <dt class="text-slate-500">Alamat Kirim</dt>
                    <dd class="font-medium text-slate-900">{{ $transaction->alamat_pengiriman }}</dd>

                    <dt class="text-slate-500">Info Kurir</dt>
                    <dd class="font-medium text-slate-900">
                        {{ $transaction->courier_info ?: 'Menunggu kasir menyiapkan barang & memesan driver daring.' }}
                    </dd>

                    <dt class="text-slate-500">Ongkir</dt>
                    <dd class="font-medium text-slate-900 tabular-nums">
                        {{ $transaction->ongkir > 0 ? $rp($transaction->ongkir) : 'Dikonfirmasi kasir saat pengiriman' }}
                    </dd>
                </dl>
            </section>
        @endif

        {{-- Item Details --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6">
            <h2 class="text-sm font-bold text-slate-900">Rincian Pesanan</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-xs font-semibold text-slate-400 uppercase">
                            <th class="pb-2.5 pr-3">Produk</th>
                            <th class="pb-2.5 pr-3 text-right">Harga</th>
                            <th class="pb-2.5 pr-3 text-right">Qty</th>
                            <th class="pb-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @foreach ($transaction->details as $detail)
                            <tr>
                                <td class="py-3 pr-3 font-medium text-slate-800">{{ $detail->product->nama_produk ?? '-' }}</td>
                                <td class="py-3 pr-3 text-right tabular-nums text-slate-600">{{ $rp($detail->harga_satuan) }}</td>
                                <td class="py-3 pr-3 text-right tabular-nums text-slate-600">{{ $detail->qty }}</td>
                                <td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ $rp($detail->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-4 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Metode Pembayaran</span>
                    <span class="font-medium text-slate-800">
                        {{ $transaction->metode_bayar === 'tunai' ? 'Bayar di Toko (Tunai)' : strtoupper($transaction->metode_bayar) }}
                        · Harga {{ ucfirst($transaction->tipe_harga) }}
                    </span>
                </div>
                @if ($transaction->ongkir > 0)
                    <div class="flex justify-between text-slate-500">
                        <span>Ongkir Kurir</span>
                        <span class="tabular-nums text-slate-800">{{ $rp($transaction->ongkir) }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-1 text-base font-bold text-slate-900">
                    <span>Total Tagihan</span>
                    <span class="text-[#2563EB] tabular-nums">{{ $rp($transaction->total_harga) }}</span>
                </div>
            </div>
        </section>
    </main>
    @if (session('success'))
        <script>
            try { localStorage.removeItem('froshelf_cart'); } catch (_) {}
        </script>
    @endif
</body>
</html>
