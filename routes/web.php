<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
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

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/guidance', [GuidanceController::class, 'index'])->name('guidance.index');

    // F-04: Transaksi & Status Pesanan (Kevin) — dapat diakses Pemilik & Staf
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