<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    /**
     * Majukan status pesanan online satu tahap:
     * menunggu → siap_diambil_dikirim → selesai.
     * Jika pesanan GoSend menuju tahap Dikirim, staf dapat mengisi info kurir & ongkir.
     */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->isCancelled()) {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah statusnya.');
        }

        if ($request->filled('status')) {
            $validatedStatus = $request->validate([
                'status' => ['required', 'in:menunggu,siap_diambil_dikirim,selesai,dibatalkan'],
            ]);
            $next = $validatedStatus['status'];
        } else {
            $next = $transaction->nextStatus();
        }

        if ($next === null) {
            return back()->with('error', 'Status pesanan ini tidak bisa diubah lagi.');
        }

        if ($next === 'dibatalkan') {
            if (! $transaction->cancelAndRestoreStock('Dibatalkan oleh kasir/admin.')) {
                return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat dibatalkan.');
            }

            if ($transaction->user_id === null && $request->user()) {
                $transaction->update(['user_id' => $request->user()->id]);
            }

            return back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
        }

        $updates = ['status' => $next];

        // Catat staf/pemilik yang pertama kali memproses pesanan mandiri pelanggan
        if ($transaction->user_id === null && $request->user()) {
            $updates['user_id'] = $request->user()->id;
        }

        if ($next === 'siap_diambil_dikirim' && $transaction->metode_pengiriman === 'gosend') {
            $validated = $request->validate([
                'courier_info' => ['nullable', 'string', 'max:150'],
                'ongkir' => ['nullable', 'integer', 'min:0'],
            ], [
                'courier_info.max' => 'Info kurir maksimal 150 karakter.',
                'ongkir.integer' => 'Ongkir harus berupa angka bulat.',
                'ongkir.min' => 'Ongkir tidak boleh negatif.',
            ]);

            if (! empty($validated['courier_info'])) {
                $updates['courier_info'] = trim($validated['courier_info']);
            }

            if (array_key_exists('ongkir', $validated) && $validated['ongkir'] !== null) {
                $newOngkir = (int) $validated['ongkir'];
                $subtotalProduk = max(0, (int) $transaction->total_harga - (int) $transaction->ongkir);
                $updates['ongkir'] = $newOngkir;
                $updates['total_harga'] = $subtotalProduk + $newOngkir;
                if ($transaction->metode_bayar !== 'tunai') {
                    $updates['uang_dibayar'] = $updates['total_harga'];
                }
            }
        }

        if ($next === 'selesai' && $transaction->metode_bayar === 'tunai' && (int) $transaction->uang_dibayar === 0) {
            $updates['uang_dibayar'] = $transaction->total_harga;
            $updates['kembalian'] = 0;
        }

        $transaction->update($updates);

        return back()->with('success', 'Status diperbarui menjadi "' . $transaction->statusLabel() . '".');
    }

    /**
     * Verifikasi Kode / QR Pick-Up oleh Staf/Kasir (F-12) untuk menyelesaikan pengambilan di toko.
     */
    public function verifyPickup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_code' => ['required', 'string', 'max:30'],
        ], [
            'pickup_code.required' => 'Masukkan atau pindai kode Pick-Up / nomor transaksi terlebih dahulu.',
        ]);

        $code = strtoupper(trim($validated['pickup_code']));

        $transaction = Transaction::where('pickup_code', $code)
            ->orWhere('nomor_transaksi', $code)
            ->first();

        if (! $transaction) {
            return back()
                ->with('error', "Kode Pick-Up \"{$code}\" tidak ditemukan. Periksa kembali kode bukti pelanggan.")
                ->withInput();
        }

        if ($transaction->isCancelled()) {
            return back()
                ->with('error', "Pesanan {$transaction->nomor_transaksi} sudah dibatalkan karena melewati batas waktu.");
        }

        if ($transaction->metode_pengiriman !== 'ambil') {
            return back()
                ->with('error', "Transaksi {$transaction->nomor_transaksi} bukan pesanan Ambil di Toko (Pick-Up).");
        }

        if ($transaction->status === 'selesai') {
            return redirect()
                ->route('transactions.show', $transaction)
                ->with('error', "Pesanan {$transaction->nomor_transaksi} ({$transaction->pickup_code}) sudah pernah diambil dan berstatus Selesai.");
        }

        $updates = [
            'status' => 'selesai',
        ];

        if ($transaction->user_id === null && $request->user()) {
            $updates['user_id'] = $request->user()->id;
        }

        // Jika Bayar di Toko (tunai saat pick-up), tandai tagihan telah dilunasi saat serah terima
        if ($transaction->metode_bayar === 'tunai' && (int) $transaction->uang_dibayar < (int) $transaction->total_harga) {
            $updates['uang_dibayar'] = $transaction->total_harga;
            $updates['kembalian'] = 0;
        }

        $transaction->update($updates);

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', "Pick-Up {$transaction->pickup_code} ({$transaction->nomor_transaksi}) berhasil diverifikasi! Status pesanan kini Selesai.");
    }
}
