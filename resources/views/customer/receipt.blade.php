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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bukti Pesanan {{ $transaction->nomor_transaksi }} — Shelly Frozen</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-shelly-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (! empty($midtransConfigured))
        <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-[#F7F8FC] text-[#0F172A] font-sans antialiased">
    @include('customer.partials.navbar', ['activePage' => 'receipt'])

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 sm:py-8 space-y-5">
        @if (session('success'))
            <div role="status" class="flex items-center gap-2 rounded-xl bg-[#EFF6FF] px-4 py-3 text-sm font-medium text-[#1E3A8A]">
                <span class="h-2 w-2 shrink-0 rounded-full bg-[#2563EB]"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="flex items-center gap-2 rounded-xl bg-[#FFE4E6] px-4 py-3 text-sm font-medium text-[#93000A]">
                <span class="h-2 w-2 shrink-0 rounded-full bg-[#BA1A1A]"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- 2-Column Responsive Layout (Matching Checkout on Desktop) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- LEFT COLUMN (7 cols): Invoice Summary + Line Items --}}
            <div class="lg:col-span-7 space-y-5 order-2 lg:order-1">
                {{-- Header Invoice Card --}}
                <section class="rounded-2xl border border-[#CBD5E1]/80 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs font-medium text-slate-500">Nomor Invoice</p>
                    <h1 class="mt-0.5 text-xl font-bold tracking-tight text-slate-900">{{ $transaction->nomor_transaksi }}</h1>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $transaction->created_at?->format('d M Y, H:i') }} WIB · {{ $transaction->nama_pemesan }} ({{ $transaction->nomor_wa }})
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $transaction->statusBadgeClass() }}">
                        {{ $transaction->statusLabel() }}
                    </span>
                    <button type="button"
                            onclick="window.print()"
                            class="print:hidden inline-flex items-center gap-1.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] px-3 py-1 text-xs font-semibold text-slate-700 transition-colors">
                        <span>Cetak / Simpan Nota</span>
                    </button>
                </div>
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

        {{-- Item Details (Moved into Left Column) --}}
        <section class="rounded-2xl border border-[#CBD5E1]/80 bg-white p-5 sm:p-6 shadow-xs">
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
                                <td class="py-3 pr-3 font-medium text-slate-800">
                                    {{ $detail->product->nama_produk ?? '-' }}
                                    @if ($detail->product && $detail->product->trashed())
                                        <span class="ml-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">Dihapus</span>
                                    @endif
                                </td>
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
                @if ((int) ($transaction->pajak ?? 0) > 0)
                    <div class="flex justify-between text-slate-500">
                        <span>PPN (11%)</span>
                        <span class="tabular-nums text-slate-800">{{ $rp((int) $transaction->pajak) }}</span>
                    </div>
                @endif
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
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 print:hidden">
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
            </div>

            {{-- RIGHT COLUMN (5 cols, Sticky on Desktop): Active Payment / QR Pick-Up / GoSend Panel --}}
            <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-5 order-1 lg:order-2">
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

                    {{-- Pembayaran Otomatis via Midtrans Snap Sandbox (QRIS / Virtual Account) --}}
                    <div class="rounded-2xl bg-[#EFF6FF] p-4 sm:p-5 space-y-3 print:hidden">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="space-y-0.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#2563EB]">
                                    Midtrans Sandbox · Verifikasi Otomatis
                                </span>
                                <p class="text-sm font-bold text-[#0F172A]">
                                    Bayar {{ $transaction->metode_bayar === 'qris' ? 'QRIS' : 'Virtual Account Bank' }} via Midtrans
                                </p>
                            </div>
                            <span class="text-base font-extrabold text-[#2563EB] tabular-nums">{{ $rp($transaction->total_harga) }}</span>
                        </div>

                        @if (! empty($midtransConfigured))
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="button"
                                        id="midtrans-pay-btn"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white transition-colors shadow-[0_6px_18px_-4px_rgba(37,99,235,0.32)]">
                                    <span>Bayar Sekarang (Midtrans)</span>
                                </button>
                                <form method="POST" action="{{ route('customer.order.midtrans_sync', ['nomor_transaksi' => $transaction->nomor_transaksi]) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center rounded-xl bg-white hover:bg-slate-50 border border-slate-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-[#0F172A] transition-colors">
                                        Cek Status Pembayaran
                                    </button>
                                </form>
                            </div>
                            <p id="midtrans-pay-status" class="text-xs font-medium text-[#1E3A8A] hidden"></p>
                            <p class="text-[11px] text-[#475569]">
                                Setelah QR/VA muncul, selesaikan simulasi bayar di
                                <a href="https://simulator.sandbox.midtrans.com" target="_blank" rel="noopener" class="font-semibold text-[#2563EB] underline">Midtrans Sandbox Simulator ↗</a>,
                                lalu klik <strong>Cek Status Pembayaran</strong> — status akan otomatis lunas &amp; QR Pick-Up langsung muncul!
                            </p>
                        @else
                            <p class="text-xs text-[#1E3A8A]">
                                Isi <code class="font-mono font-semibold">MIDTRANS_SERVER_KEY</code> dan <code class="font-mono font-semibold">MIDTRANS_CLIENT_KEY</code> (Sandbox) di file <code class="font-mono font-semibold">.env</code> untuk mengaktifkan popup pembayaran Midtrans otomatis.
                            </p>
                        @endif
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
                    <dd class="font-medium text-slate-900">
                        {{ $transaction->alamat_pengiriman }}
                        @if ($transaction->jarak_km !== null)
                            <span class="ml-1 text-xs font-semibold text-[#2563EB]">({{ number_format((float) $transaction->jarak_km, 1, ',', '.') }} km dari toko)</span>
                        @endif
                    </dd>

                    <dt class="text-slate-500">Info Kurir</dt>
                    <dd class="font-medium text-slate-900">
                        {{ $transaction->courier_info ?: 'Menunggu kasir menyiapkan barang & memesan driver daring.' }}
                    </dd>

                    <dt class="text-slate-500">Ongkir</dt>
                    <dd class="font-medium text-slate-900 tabular-nums">
                        {{ $transaction->ongkir > 0 ? $rp($transaction->ongkir) : 'Dibayar langsung ke driver / aplikasi GoSend (di luar tagihan Midtrans)' }}
                    </dd>
                </dl>
            </section>
        @else
            <section class="rounded-2xl border border-[#CBD5E1]/80 bg-white p-5 sm:p-6 space-y-3 shadow-xs print:hidden">
                <h2 class="text-sm font-bold text-[#0F172A]">Status Akhir Pesanan</h2>
                <p class="text-xs text-[#475569]">
                    {{ $transaction->isCancelled()
                        ? 'Pesanan ini telah dibatalkan. Anda dapat membuat pesanan baru kapan saja melalui katalog.'
                        : 'Terima kasih telah berbelanja di Frozen Shelly! Simpan atau cetak halaman ini sebagai nota digital Anda.' }}
                </p>
                <div class="flex flex-wrap gap-2.5 pt-1">
                    <a href="{{ route('customer.order') }}"
                       class="flex-1 text-center rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] px-4 py-2.5 text-xs font-semibold text-white transition-colors">
                        Pesan Lagi
                    </a>
                    <a href="{{ route('customer.order.track') }}"
                       class="flex-1 text-center rounded-xl border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] px-4 py-2.5 text-xs font-semibold text-[#0F172A] transition-colors">
                        Lihat Riwayat
                    </a>
                </div>
            </section>
        @endif
            </div>
        </div>
    </main>
    @php
        $currentOrderPayload = [
            'nomor_transaksi' => $transaction->nomor_transaksi,
            'nama_pemesan' => $transaction->nama_pemesan ?? 'Pelanggan',
            'tanggal' => ($transaction->created_at?->format('d M Y, H:i') ?? $transaction->tanggal->format('d M Y')) . ' WIB',
            'status_label' => $transaction->statusLabel(),
            'total_formatted' => $rp($transaction->total_harga),
        ];
    @endphp
    <script>
        try {
            @if (session('success'))
                localStorage.removeItem('froshelf_cart');
            @endif
            const historyKey = 'froshelf_order_history';
            const currentOrder = @json($currentOrderPayload);
            const existing = JSON.parse(localStorage.getItem(historyKey) || '[]');
            const filtered = Array.isArray(existing)
                ? existing.filter((item) => item && item.nomor_transaksi !== currentOrder.nomor_transaksi)
                : [];
            filtered.unshift(currentOrder);
            localStorage.setItem(historyKey, JSON.stringify(filtered.slice(0, 10)));

            const cart = JSON.parse(localStorage.getItem('froshelf_cart') || '{}');
            const count = Object.values(cart).reduce((sum, qty) => sum + (parseInt(qty, 10) || 0), 0);
            const badge = document.getElementById('header-cart-badge');
            if (badge) badge.textContent = String(count);
        } catch (_) {}

        // Midtrans Snap Sandbox Handler
        const payBtn = document.getElementById('midtrans-pay-btn');
        const payStatus = document.getElementById('midtrans-pay-status');
        if (payBtn) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const tokenUrl = @json(route('customer.order.midtrans_token', ['nomor_transaksi' => $transaction->nomor_transaksi]));
            const syncUrl = @json(route('customer.order.midtrans_sync', ['nomor_transaksi' => $transaction->nomor_transaksi]));

            const showStatus = (msg) => {
                if (!payStatus) return;
                payStatus.textContent = msg;
                payStatus.classList.remove('hidden');
            };

            const syncAfterSnap = async () => {
                showStatus('Memverifikasi status pembayaran ke Midtrans...');
                try {
                    const res = await fetch(syncUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    showStatus(data.message || 'Status diperbarui.');
                    if (data.paid) {
                        window.location.reload();
                    }
                } catch (_) {
                    showStatus('Silakan klik tombol "Cek Status Pembayaran" untuk memperbarui status.');
                }
            };

            const openMidtransSnap = async () => {
                payBtn.disabled = true;
                showStatus('Menghubungkan ke Midtrans Sandbox...');
                try {
                    const res = await fetch(tokenUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    if (!res.ok || !data.snap_token) {
                        showStatus(data.message || 'Gagal membuka Midtrans Snap.');
                        payBtn.disabled = false;
                        return;
                    }
                    if (!window.snap) {
                        showStatus('Script Midtrans Snap belum termuat. Periksa koneksi internet Anda.');
                        payBtn.disabled = false;
                        return;
                    }
                    showStatus('Jendela pembayaran Midtrans terbuka...');
                    window.snap.pay(data.snap_token, {
                        onSuccess: () => syncAfterSnap(),
                        onPending: () => syncAfterSnap(),
                        onError: () => {
                            showStatus('Terjadi kesalahan saat memproses pembayaran di Midtrans.');
                            payBtn.disabled = false;
                        },
                        onClose: () => {
                            syncAfterSnap();
                            payBtn.disabled = false;
                        },
                    });
                } catch (_) {
                    showStatus('Gagal menghubungi server Midtrans.');
                    payBtn.disabled = false;
                }
            };

            payBtn.addEventListener('click', openMidtransSnap);

            @if (session('auto_open_midtrans'))
                const waitForSnap = (tries = 0) => {
                    if (window.snap) {
                        openMidtransSnap();
                    } else if (tries < 20) {
                        setTimeout(() => waitForSnap(tries + 1), 150);
                    }
                };
                waitForSnap();
            @endif
        }
    </script>
</body>
</html>
