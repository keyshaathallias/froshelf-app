<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class OrderStatusController extends Controller
{
    /** Majukan status pesanan WA satu tahap: menunggu → diproses → siap/dikirim → selesai. */
    public function update(Transaction $transaction)
    {
        $next = $transaction->nextStatus();

        if ($next === null) {
            return back()->with('error', 'Status pesanan ini tidak bisa diubah lagi.');
        }

        $transaction->update(['status' => $next]);

        return back()->with('success', 'Status diperbarui menjadi "' . $transaction->statusLabel() . '".');
    }
}
