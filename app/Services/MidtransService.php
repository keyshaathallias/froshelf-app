<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function snapJsUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function snapApiUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    private function coreApiBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    /**
     * Buat atau ambil Snap Token Midtrans untuk transaksi QRIS / Transfer Bank (VA).
     */
    public function getOrCreateSnapToken(Transaction $transaction): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kunci API Midtrans Sandbox belum diatur di file .env.');
        }

        if (filled($transaction->snap_token)) {
            return $transaction->snap_token;
        }

        $transaction->loadMissing('details.product');

        $itemDetails = $transaction->details->map(fn ($d) => [
            'id' => (string) $d->product_id,
            'price' => (int) $d->harga_satuan,
            'quantity' => (int) $d->qty,
            'name' => mb_substr((string) ($d->product->nama_produk ?? 'Produk Frozen'), 0, 50),
        ])->values()->all();

        if ((int) ($transaction->pajak ?? 0) > 0) {
            $itemDetails[] = [
                'id' => 'TAX-PPN11',
                'price' => (int) $transaction->pajak,
                'quantity' => 1,
                'name' => 'PPN 11%',
            ];
        }

        if ((int) ($transaction->ongkir ?? 0) > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $transaction->ongkir,
                'quantity' => 1,
                'name' => 'Ongkir Kurir',
            ];
        }

        $enabledPayments = match ($transaction->metode_bayar) {
            'qris' => ['other_qris', 'gopay', 'shopeepay'],
            'transfer' => match ($transaction->bank_tujuan) {
                'BCA' => ['bca_va'],
                'Mandiri' => ['echannel'],
                'BRI' => ['bri_va'],
                'BNI' => ['bni_va'],
                default => ['bca_va', 'bni_va', 'bri_va', 'echannel'],
            },
            default => ['other_qris', 'bca_va', 'bni_va', 'bri_va', 'echannel'],
        };

        $payload = [
            'transaction_details' => [
                'order_id' => $transaction->nomor_transaksi,
                'gross_amount' => (int) $transaction->total_harga,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $transaction->nama_pemesan ?: 'Pelanggan Shelly Frozen',
                'phone' => $transaction->nomor_wa ?: '',
            ],
            'enabled_payments' => $enabledPayments,
        ];

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->post($this->snapApiUrl(), $payload);

        if (! $response->successful() || ! $response->json('token')) {
            $msg = $response->json('error_messages.0') ?? $response->body();
            throw new RuntimeException('Gagal membuat sesi Midtrans: ' . $msg);
        }

        $token = (string) $response->json('token');
        $transaction->update([
            'snap_token' => $token,
            'midtrans_status' => $transaction->midtrans_status ?: 'pending',
        ]);

        return $token;
    }

    /**
     * Cek status transaksi langsung ke Midtrans Status API (bekerja di localhost tanpa ngrok).
     */
    public function syncTransactionStatus(Transaction $transaction): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kunci API Midtrans Sandbox belum diatur di file .env.');
        }

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->get($this->coreApiBaseUrl() . '/v2/' . urlencode($transaction->nomor_transaksi) . '/status');

        if (! $response->successful()) {
            return [
                'status' => $transaction->midtrans_status ?? 'pending',
                'paid' => false,
                'message' => 'Pembayaran belum tercatat di Midtrans. Selesaikan pembayaran di popup Midtrans terlebih dahulu.',
            ];
        }

        $txStatus = (string) $response->json('transaction_status', 'pending');
        $fraudStatus = (string) $response->json('fraud_status', '');

        return $this->applyMidtransStatus($transaction, $txStatus, $fraudStatus);
    }

    /**
     * Verifikasi signature webhook Midtrans (SHA-512).
     */
    public function isValidSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Terapkan status dari Midtrans ke transaksi FroShelf.
     */
    public function applyMidtransStatus(Transaction $transaction, string $txStatus, string $fraudStatus = ''): array
    {
        $isPaid = $txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus !== 'challenge');

        if ($isPaid) {
            $updates = [
                'midtrans_status' => $txStatus,
                'uang_dibayar' => (int) $transaction->total_harga,
                'kembalian' => 0,
            ];

            if ($transaction->status === 'menunggu') {
                $updates['status'] = 'siap_diambil_dikirim';
            }

            $transaction->update($updates);

            return [
                'status' => $txStatus,
                'paid' => true,
                'message' => 'Pembayaran Midtrans berhasil (Lunas)! Pesanan Anda kini Siap Diambil / Dikirim.',
            ];
        }

        if (in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
            $transaction->update(['midtrans_status' => $txStatus]);
            if ($transaction->status === 'menunggu') {
                $transaction->cancelAndRestoreStock("Pembayaran Midtrans {$txStatus}.");
            }

            return [
                'status' => $txStatus,
                'paid' => false,
                'message' => "Pembayaran Midtrans berstatus {$txStatus}. Pesanan dibatalkan dan stok dikembalikan.",
            ];
        }

        $transaction->update(['midtrans_status' => $txStatus]);

        return [
            'status' => $txStatus,
            'paid' => false,
            'message' => 'Pembayaran masih menunggu penyelesaian di Midtrans (status: ' . $txStatus . ').',
        ];
    }
}
