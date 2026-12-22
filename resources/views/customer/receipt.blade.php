@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $currentIndex = array_search($transaction->status, \App\Models\Transaction::STATUS_FLOW, true);
    $isAmbil = $transaction->metode_pengiriman === 'ambil';
    $isNonTunai = in_array($transaction->metode_bayar, ['qris', 'transfer'], true);
    $awaitingPaymentProof = ! $transaction->isCancelled() && $isNonTunai && $transaction->status === 'menunggu' && ! $transaction->bukti_bayar;
    $awaitingCashierConfirm = ! $transaction->isCancelled() && $isNonTunai && $transaction->status === 'menunggu' && (bool) $transaction->bukti_bayar;
    $canShowPickupQr = ! $transaction->isCancelled() && $isAmbil && $transaction->pickup_code && ($transaction->metode_bayar === 'tunai' || $transaction->status !== 'menunggu');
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
            <div role="status" class="flex items-center gap-2 rounded-xl bg-[#EFF6FF] px-4 py-3 text-sm font-medium text-[#1E3A8A]">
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

            {{-- Progress Flow or Cancelled Notice --}}
            @if ($transaction->isCancelled())
                <div class="mt-4 rounded-xl bg-[#FFE4E6] p-4 text-xs sm:text-sm text-[#93000A]">
                    <p class="font-bold">Pesanan Dibatalkan</p>
                    <p class="mt-0.5">
                        Pesanan ini dibatalkan karena melewati batas waktu {{ \App\Models\Transaction::ORDER_TIMEOUT_HOURS }} jam atau dibatalkan oleh kasir. Stok produk telah dikembalikan dan kode pick-up tidak berlaku lagi.
                    </p>
                </div>
            @else
                <div class="mt-4">
                    <p class="mb-2.5 text-xs font-semibold text-slate-500 uppercase">Progres Pesanan</p>
                    <ol class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                        @foreach (\App\Models\Transaction::STATUS_FLOW as $i => $step)
                            @php $done = $currentIndex !== false && $i <= $currentIndex; @endphp
                            <li class="rounded-xl px-3 py-2 text-center text-xs font-semibold {{ $done ? 'bg-[#EFF6FF] text-[#2563EB]' : 'bg-[#F1F5F9] text-[#64748B]' }}">
                                {{ $i + 1 }}. {{ $transaction->statusLabel($step) }}
                            </li>
                        @endforeach
                    </ol>
                    @if ($transaction->status === 'menunggu' && $transaction->expiresAt())
                        <p class="mt-3 rounded-xl bg-[#FEF3C7] px-3.5 py-2.5 text-xs font-medium text-[#92400E]">
                            Batas waktu konfirmasi/pengambilan: sebelum pukul <strong>{{ $transaction->expiresAt()->format('H:i') }} WIB</strong> ({{ \App\Models\Transaction::ORDER_TIMEOUT_HOURS }} jam sejak pesanan dibuat), atau pesanan otomatis dibatalkan.
                        </p>
                    @endif
                </div>
            @endif
        </section>

        {{-- Stage 1 & 2: Payment Card (QRIS / Transfer + Upload) OR Waiting Cashier Confirmation --}}
        @if ($awaitingPaymentProof || $awaitingCashierConfirm)
            @php
                $bankCode = $transaction->bank_tujuan ?: 'BCA';
                $bankInfo = \App\Models\Transaction::BANK_ACCOUNTS[$bankCode] ?? \App\Models\Transaction::BANK_ACCOUNTS['BCA'];
            @endphp
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 space-y-5">
                @if ($awaitingPaymentProof)
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">
                                {{ $transaction->metode_bayar === 'qris' ? '1. Bayar via QRIS' : '1. Transfer ke Rekening Tujuan' }}
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $transaction->metode_bayar === 'qris'
                                    ? 'Scan QRIS di bawah menggunakan aplikasi e-wallet atau mobile banking Anda, lalu unggah bukti bayar.'
                                    : 'Transfer sesuai total tagihan ke rekening resmi Shelly Frozen di bawah ini, lalu unggah bukti bayar.' }}
                            </p>
                        </div>
                        <span class="rounded-full bg-[#EFF6FF] px-3 py-1 text-xs font-bold text-[#2563EB] tabular-nums">
                            Total: {{ $rp($transaction->total_harga) }}
                        </span>
                    </div>

                    @if ($transaction->metode_bayar === 'qris')
                        <div class="mx-auto flex w-fit flex-col items-center rounded-2xl border border-slate-200 bg-[#F7F8FC] p-5 text-center">
                            <span class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-white border border-slate-200 px-3 py-1 text-[11px] font-bold text-slate-700">
                                QRIS · SHELLY FROZEN
                            </span>
                            @if (file_exists(public_path('images/qris-shelly.png')))
                                <img src="{{ asset('images/qris-shelly.png') }}" alt="QRIS Shelly Frozen" class="h-48 w-48 rounded-xl object-contain bg-white p-2 border border-slate-200">
                            @else
                                <div data-qr-code="00020101021126610016ID.CO.QRIS.WWW01189360001430000000010215ID10200000000015204541153033605802ID5913SHELLY FROZEN6015JAKARTA SELATAN6304A1B2"
                                     class="flex h-48 w-48 items-center justify-center rounded-xl bg-white p-2 border border-slate-200 text-xs font-mono text-slate-400"
                                     aria-label="QRIS Shelly Frozen">
                                    QRIS Shelly Frozen
                                </div>
                            @endif
                            <p class="mt-2.5 text-xs font-semibold text-slate-700">NMID: ID1020000000001 · a.n. Shelly Frozen</p>
                        </div>
                    @else
                        <div class="rounded-xl bg-[#EFF6FF] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1.5 rounded-lg text-xs font-bold text-white shrink-0" style="background-color: {{ $bankInfo['color'] }}">
                                    {{ $bankCode }}
                                </span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-500">{{ $bankInfo['name'] }} · a.n. {{ $bankInfo['holder'] }}</p>
                                    <p id="rek-number" class="text-lg font-extrabold tracking-wide text-slate-900 tabular-nums">{{ $bankInfo['rekening'] }}</p>
                                </div>
                            </div>
                            <button type="button"
                                    onclick="navigator.clipboard?.writeText('{{ str_replace('-', '', $bankInfo['rekening']) }}'); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin No. Rekening', 1800);"
                                    class="rounded-xl border border-[#2563EB]/30 bg-white hover:bg-[#EFF6FF] px-4 py-2 text-xs font-semibold text-[#2563EB] transition-colors shrink-0">
                                Salin No. Rekening
                            </button>
                        </div>
                    @endif
                @endif

                {{-- Upload / Status Bukti Pembayaran --}}
                <div class="{{ $awaitingPaymentProof ? 'border-t border-slate-100 pt-4' : '' }} space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-slate-900">
                            {{ $awaitingCashierConfirm ? 'Menunggu Konfirmasi Pembayaran' : '2. Unggah Bukti Pembayaran' }}
                        </h3>
                        @if ($transaction->bukti_bayar)
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                ✓ Bukti Terunggah
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                Belum Diunggah
                            </span>
                        @endif
                    </div>

                    @if ($transaction->bukti_bayar_url)
                        <div class="flex items-center gap-3 rounded-xl bg-[#DCFCE7] p-3.5">
                            <a href="{{ $transaction->bukti_bayar_url }}" target="_blank" rel="noopener" class="shrink-0">
                                <img src="{{ $transaction->bukti_bayar_url }}" alt="Bukti Pembayaran" class="h-16 w-16 rounded-lg object-cover bg-white">
                            </a>
                            <div class="text-xs text-[#14532D] space-y-0.5">
                                <p class="font-bold">Bukti pembayaran Anda sedang dicek oleh kasir.</p>
                                <p>
                                    {{ $isAmbil
                                        ? 'Kode/QR Pick-Up akan muncul otomatis di halaman ini setelah kasir mengonfirmasi pembayaran & menyiapkan barang.'
                                        : 'Info kurir GoSend akan muncul otomatis setelah kasir mengonfirmasi pembayaran Anda.' }}
                                </p>
                            </div>
                        </div>
                    @endif

                    @if ($errors->has('bukti_bayar'))
                        <div class="rounded-xl bg-[#FFE4E6] px-3.5 py-2.5 text-xs text-[#93000A]">
                            {{ $errors->first('bukti_bayar') }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('customer.order.upload_proof', ['nomor_transaksi' => $transaction->nomor_transaksi]) }}"
                          enctype="multipart/form-data"
                          class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        @csrf
                        <input type="file"
                               name="bukti_bayar"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               class="flex-1 text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-[#EFF6FF] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-[#2563EB] hover:file:bg-[#DBEAFE]">
                        <button type="submit"
                                class="rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] px-5 py-2.5 text-xs font-semibold text-white transition-colors shrink-0">
                            {{ $transaction->bukti_bayar ? 'Ganti Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                        </button>
                    </form>
                </div>
            </section>
        @endif

        {{-- Stage 3: Pick-Up QR Verification Card (only after payment confirmed, or Bayar di Toko) --}}
        @if ($canShowPickupQr)
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 text-center sm:p-6">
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
                    <p class="mt-4 inline-flex rounded-xl bg-[#EFF6FF] px-3.5 py-2 text-xs font-medium text-[#1E3A8A]">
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

            @php
                $waItems = $transaction->details
                    ->map(fn ($d) => '- ' . ($d->product->nama_produk ?? 'Produk') . ' (' . $d->qty . 'x)')
                    ->implode("\n");
                $waMsg = "Halo Shelly Frozen! Saya sudah membuat pesanan:\n"
                    . "No. Invoice: {$transaction->nomor_transaksi}\n"
                    . "Nama: {$transaction->nama_pemesan}\n"
                    . "Pengiriman: " . ($isAmbil ? "Ambil di Toko ({$transaction->pickup_code})" : 'Kirim GoSend') . "\n"
                    . "Metode Bayar: " . strtoupper($transaction->metode_bayar) . "\n"
                    . "Total: " . $rp($transaction->total_harga) . "\n\n"
                    . "Rincian:\n{$waItems}\n\n"
                    . "Mohon konfirmasi ya, terima kasih!";
                $waConfirmUrl = 'https://wa.me/6281288904410?text=' . rawurlencode($waMsg);
            @endphp
            @if (! $transaction->isCancelled())
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">
                        Butuh bantuan atau ingin konfirmasi cepat? Anda bisa chat admin via WhatsApp (opsional).
                    </p>
                    <a href="{{ $waConfirmUrl }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-[#25D366] hover:bg-[#1EB958] px-4 py-2.5 text-xs font-bold text-white transition-colors shrink-0">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99 0-1.42.75-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.41-.07.65.5.24.58.82 2.01.89 2.16.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.45.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z" />
                        </svg>
                        <span>Chat Admin via WhatsApp</span>
                    </a>
                </div>
            @endif
        </section>
    </main>
    @if (session('success'))
        <script>
            try { localStorage.removeItem('froshelf_cart'); } catch (_) {}
        </script>
    @endif
</body>
</html>
