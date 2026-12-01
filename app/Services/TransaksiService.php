<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    public function proses(array $items, float $ongkir, float $bayar): array
    {
        return DB::transaction(function () use ($items, $ongkir, $bayar) {
            $subtotal = 0;

            foreach ($items as $item) {
                // lockForUpdate mencegah dua transaksi mengurangi stok bersamaan
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                // Cegah stok minus: qty <= stok_saat_ini
                if ($item['qty'] > $product->stok) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama} tidak cukup (tersisa {$product->stok}).",
                    ]);
                }

                $subtotal += $product->harga * $item['qty'];
                $product->decrement('stok', $item['qty']);
            }

            $total = $subtotal + $ongkir;

            if ($bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang bayar kurang dari total belanja.',
                ]);
            }

            return [
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $bayar - $total,
            ];
        });
    }
}