<?php

use App\Models\Transaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-stale', function () {
    $count = Transaction::expireStaleOrders();
    $this->info("Berhasil membatalkan {$count} pesanan kadaluarsa dan mengembalikan stok.");
})->purpose('Batalkan pesanan online yang melewati batas waktu 2 jam dan kembalikan stok');

Schedule::command('orders:expire-stale')->everyFifteenMinutes();
