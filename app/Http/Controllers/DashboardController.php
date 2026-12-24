<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Ringkas Pemilik (F-09) dengan fallback aman
     * jika tabel products/transactions/categories belum dimigrasi anggota lain.
     */
    public function index(Request $request): View
    {
        $period = $request->query('periode', 'hari_ini');
        $tanggalMulai = trim((string) $request->query('tanggal_mulai', ''));
        $tanggalAkhir = trim((string) $request->query('tanggal_akhir', ''));

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        if ($tanggalMulai !== '' || $tanggalAkhir !== '') {
            $period = 'kustom';
            $startDate = $tanggalMulai !== '' ? Carbon::parse($tanggalMulai) : Carbon::parse($tanggalAkhir);
            $endDate = $tanggalAkhir !== '' ? Carbon::parse($tanggalAkhir) : $startDate->copy();
            if ($endDate->lt($startDate)) {
                [$startDate, $endDate] = [$endDate, $startDate];
            }
            $rangeStart = $startDate->copy()->startOfDay();
            $rangeEnd = $endDate->copy()->endOfDay();
            $tanggalMulai = $startDate->toDateString();
            $tanggalAkhir = $endDate->toDateString();
            $rangeLabel = $startDate->isSameDay($endDate)
                ? $startDate->format('d M Y')
                : $startDate->format('d M') . ' – ' . $endDate->format('d M Y');
        } else {
            if (! in_array($period, ['hari_ini', '7_hari', 'bulan_ini'], true)) {
                $period = 'hari_ini';
            }
            $rangeEnd = $today->copy()->endOfDay();
            [$rangeStart, $rangeLabel] = match ($period) {
                '7_hari' => [$today->copy()->subDays(6)->startOfDay(), '7 Hari Terakhir'],
                'bulan_ini' => [$today->copy()->startOfMonth(), 'Bulan Ini'],
                default => [$today->copy()->startOfDay(), 'Hari Ini'],
            };
        }

        $hasProducts = Schema::hasTable('products');
        $hasTransactions = Schema::hasTable('transactions');
        $hasTransactionDetails = Schema::hasTable('transaction_details');
        $hasCategories = Schema::hasTable('categories');

        $omzetPeriode = 0;
        $omzetToko = 0;
        $omzetWa = 0;
        $omzetKemarin = 0;
        $omzetChangePercent = null;
        $totalTransaksi = 0;
        $transaksiToko = 0;
        $transaksiWa = 0;
        $transaksiWeb = 0;
        $pesananAktif = 0;
        $pesananMenunggu = 0;
        $pesananSiap = 0;

        $totalProduk = 0;
        $lowStockProducts = collect();
        $expiringProducts = collect();
        $dailyRevenue = collect();
        $categorySales = collect();

        if ($hasTransactions) {
            \App\Models\Transaction::expireStaleOrders();

            $baseQuery = DB::table('transactions')
                ->whereBetween('created_at', [$rangeStart, $rangeEnd])
                ->where('status', '!=', 'dibatalkan');

            $omzetPeriode = (int) (clone $baseQuery)->sum('total_harga');
            $omzetToko = (int) (clone $baseQuery)->where('kanal', 'toko')->sum('total_harga');
            $omzetWa = (int) (clone $baseQuery)->whereIn('kanal', ['wa', 'web'])->sum('total_harga');
            $totalTransaksi = (int) (clone $baseQuery)->count();
            $transaksiToko = (int) (clone $baseQuery)->where('kanal', 'toko')->count();
            $transaksiWa = (int) (clone $baseQuery)->where('kanal', 'wa')->count();
            $transaksiWeb = (int) (clone $baseQuery)->where('kanal', 'web')->count();

            $pesananMenunggu = (int) DB::table('transactions')
                ->whereIn('kanal', ['wa', 'web'])
                ->where('status', 'menunggu')
                ->count();
            $pesananSiap = (int) DB::table('transactions')
                ->whereIn('kanal', ['wa', 'web'])
                ->where('status', 'siap_diambil_dikirim')
                ->count();
            $pesananAktif = $pesananMenunggu + $pesananSiap;

            if ($period === 'hari_ini') {
                $omzetKemarin = (int) DB::table('transactions')
                    ->whereDate('created_at', $yesterday)
                    ->where('status', '!=', 'dibatalkan')
                    ->sum('total_harga');

                if ($omzetKemarin > 0) {
                    $omzetChangePercent = (int) round((($omzetPeriode - $omzetKemarin) / $omzetKemarin) * 100);
                }
            }

            // Grafik Omzet 7 Hari Terakhir (hindari bentrok nama kolom `transactions.tanggal` pada MySQL ONLY_FULL_GROUP_BY)
            $start7Days = $today->copy()->subDays(6)->startOfDay();
            $rawDaily = DB::table('transactions')
                ->selectRaw('DATE(created_at) as hari, SUM(total_harga) as total')
                ->where('created_at', '>=', $start7Days)
                ->where('status', '!=', 'dibatalkan')
                ->groupByRaw('DATE(created_at)')
                ->pluck('total', 'hari');

            $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i);
                $key = $date->toDateString();
                $dailyRevenue->push([
                    'label' => $dayNames[$date->dayOfWeek],
                    'date' => $date->format('d/m'),
                    'total' => (int) ($rawDaily[$key] ?? 0),
                ]);
            }
        } else {
            $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i);
                $dailyRevenue->push([
                    'label' => $dayNames[$date->dayOfWeek],
                    'date' => $date->format('d/m'),
                    'total' => 0,
                ]);
            }
        }

        if ($hasProducts) {
            $hasSoftDelete = Schema::hasColumn('products', 'deleted_at');
            $productQuery = fn () => $hasSoftDelete
                ? DB::table('products')->whereNull('deleted_at')
                : DB::table('products');

            $totalProduk = (int) $productQuery()->count();

            $lowStockProducts = $productQuery()
                ->whereColumn('stok_saat_ini', '<=', 'stok_minimum')
                ->orderBy('stok_saat_ini')
                ->limit(6)
                ->get(['id', 'kode_sku', 'nama_produk', 'lokasi_penyimpanan', 'stok_saat_ini', 'stok_minimum']);

            $expiringLimit = $today->copy()->addDays(30)->toDateString();
            $expiringProducts = $productQuery()
                ->whereNotNull('tanggal_expired')
                ->whereDate('tanggal_expired', '<=', $expiringLimit)
                ->orderBy('tanggal_expired')
                ->limit(6)
                ->get(['id', 'kode_sku', 'nama_produk', 'lokasi_penyimpanan', 'tanggal_expired', 'stok_saat_ini']);
        }

        if ($hasTransactions && $hasTransactionDetails && $hasProducts && $hasCategories) {
            $categorySales = DB::table('transaction_details')
                ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
                ->join('products', 'products.id', '=', 'transaction_details.product_id')
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->whereBetween('transactions.created_at', [$rangeStart, $rangeEnd])
                ->where('transactions.status', '!=', 'dibatalkan')
                ->selectRaw('categories.nama_kategori, SUM(transaction_details.subtotal) as total_omzet, SUM(transaction_details.qty) as total_qty')
                ->groupBy('categories.id', 'categories.nama_kategori')
                ->orderByDesc('total_omzet')
                ->limit(5)
                ->get();
        }

        $maxDailyRevenue = max(1, (int) $dailyRevenue->max('total'));
        $totalCategoryRevenue = max(1, (int) $categorySales->sum('total_omzet'));
        $totalAlerts = $lowStockProducts->count() + $expiringProducts->count();

        return view('dashboard', [
            'period' => $period,
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
            'rangeLabel' => $rangeLabel,
            'hasProducts' => $hasProducts,
            'hasTransactions' => $hasTransactions,
            'omzetPeriode' => $omzetPeriode,
            'omzetToko' => $omzetToko,
            'omzetWa' => $omzetWa,
            'omzetChangePercent' => $omzetChangePercent,
            'totalTransaksi' => $totalTransaksi,
            'transaksiToko' => $transaksiToko,
            'transaksiWa' => $transaksiWa,
            'transaksiWeb' => $transaksiWeb,
            'pesananWaAktif' => $pesananAktif,
            'pesananMenunggu' => $pesananMenunggu,
            'pesananSiap' => $pesananSiap,
            'totalProduk' => $totalProduk,
            'totalAlerts' => $totalAlerts,
            'lowStockProducts' => $lowStockProducts,
            'expiringProducts' => $expiringProducts,
            'dailyRevenue' => $dailyRevenue,
            'maxDailyRevenue' => $maxDailyRevenue,
            'categorySales' => $categorySales,
            'totalCategoryRevenue' => $totalCategoryRevenue,
        ]);
    }
}
