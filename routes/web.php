<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuidanceController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return $request->user()->isPemilik()
            ? redirect()->route('dashboard')
            : redirect()->route('transactions.index');
    }

    return redirect()->route('customer.order');
});

// F-12: Portal Katalog & Pemesanan Mandiri Pelanggan (Publik, tanpa login)
Route::prefix('order')->group(function () {
    Route::get('/', [CustomerOrderController::class, 'index'])->name('customer.order');
    Route::get('/keranjang', [CustomerOrderController::class, 'checkout'])->name('customer.order.checkout');
    Route::post('/', [CustomerOrderController::class, 'store'])->name('customer.order.store');
    Route::get('/cek-reseller', [CustomerOrderController::class, 'checkReseller'])->name('customer.order.check_reseller');
    Route::get('/estimasi-ongkir', [CustomerOrderController::class, 'estimateShipping'])->name('customer.order.estimate_shipping');
    Route::get('/cek', [CustomerOrderController::class, 'track'])->name('customer.order.track');
    Route::get('/bukti/{nomor_transaksi}', [CustomerOrderController::class, 'receipt'])->name('customer.order.receipt');
    Route::post('/bukti/{nomor_transaksi}/upload', [CustomerOrderController::class, 'uploadProof'])->name('customer.order.upload_proof');
    Route::post('/bukti/{nomor_transaksi}/midtrans-token', [CustomerOrderController::class, 'midtransToken'])->name('customer.order.midtrans_token');
    Route::post('/bukti/{nomor_transaksi}/midtrans-sync', [CustomerOrderController::class, 'midtransSync'])->name('customer.order.midtrans_sync');
});

Route::post('/midtrans/webhook', [CustomerOrderController::class, 'midtransWebhook'])->name('midtrans.webhook');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/guidance', [GuidanceController::class, 'index'])->name('guidance.index');

    // F-04 & F-12: Transaksi, Status Pesanan & Verifikasi Pick-Up — dapat diakses Pemilik & Staf
    Route::post('/transactions/verify-pickup', [OrderStatusController::class, 'verifyPickup'])
        ->name('transactions.verify_pickup');
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('transactions/{transaction}/status', [OrderStatusController::class, 'update'])
        ->name('transactions.status.update');

    Route::middleware('role:pemilik')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // F-03: CRUD 4 Data Master (Vany) — khusus Pemilik untuk buat/ubah/hapus
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('customers', CustomerController::class);

        // F-08: Laporan & Export (Afif)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    });

    // Staf & Pemilik dapat melihat daftar produk & lokasi freezer (read-only untuk Staf)
    Route::resource('products', ProductController::class)->only(['index', 'show']);
});