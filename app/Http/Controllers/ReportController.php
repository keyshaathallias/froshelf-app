<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('reports.index', $data);
    }

    public function exportCsv(Request $request)
    {
        $data = $this->buildReportData($request);
        $transactions = $data['transactions'];
        $products = $data['products'];
        $filename = 'laporan-froshelf-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions, $products) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar karakter dan tanda baca rapi di Excel.
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['REKAP TRANSAKSI']);
            fputcsv($handle, [
                'Nomor Transaksi',
                'Tanggal',
                'Kanal',
                'Metode Pengiriman',
                'Pemesan',
                'Tipe Harga',
                'Metode Bayar',
                'Status',
                'Total Harga',
            ]);

            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $trx->nomor_transaksi,
                    optional($trx->tanggal)->format('Y-m-d') ?? '-',
                    $trx->kanal,
                    $trx->metode_pengiriman ?? '-',
                    $trx->nama_pemesan ?? ($trx->customer?->nama_pelanggan ?? 'Umum'),
                    $trx->tipe_harga,
                    $trx->metode_bayar,
                    $trx->statusLabel(),
                    (int) $trx->total_harga,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['REKAP STOK & EXPIRED PRODUK']);
            fputcsv($handle, [
                'Kode SKU',
                'Nama Produk',
                'Kategori',
                'Lokasi Penyimpanan',
                'Stok Saat Ini',
                'Stok Minimum',
                'Status Stok',
                'Tanggal Expired',
                'Status Expired',
            ]);

            foreach ($products as $prod) {
                fputcsv($handle, [
                    $prod->kode_sku,
                    $prod->nama_produk,
                    $prod->category?->nama_kategori ?? '-',
                    $prod->lokasi_penyimpanan,
                    (int) $prod->stok_saat_ini,
                    (int) $prod->stok_minimum,
                    $this->resolveStockStatus($prod),
                    optional($prod->tanggal_expired)->format('Y-m-d') ?? '-',
                    $this->resolveExpiredStatus($prod),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $filename = 'laporan-froshelf-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    private function buildReportData(Request $request): array
    {
        $transactionFilters = [
            'kanal' => $request->input('kanal'),
            'metode_bayar' => $request->input('metode_bayar'),
            'tipe_harga' => $request->input('tipe_harga'),
            'status' => $request->input('status'),
            'tanggal_dari' => $request->input('tanggal_dari'),
            'tanggal_sampai' => $request->input('tanggal_sampai'),
        ];

        $productFilters = [
            'category_id' => $request->input('category_id'),
            'lokasi_penyimpanan' => $request->input('lokasi_penyimpanan'),
            'status_stok' => $request->input('status_stok'),
            'status_expired' => $request->input('status_expired'),
        ];

        $transactions = Transaction::with('customer')
            ->search($request->input('search_trx'))
            ->filterCriteria($transactionFilters)
            ->sortDynamic($request->input('sort_trx') ?? 'tanggal', $request->input('direction_trx') ?? 'desc')
            ->get();

        $products = Product::with('category')
            ->search($request->input('search_prod'))
            ->filterCriteria($productFilters)
            ->sortDynamic($request->input('sort_prod') ?? 'tanggal_expired', $request->input('direction_prod') ?? 'asc')
            ->get();

        $totalOmzet = (int) $transactions->sum('total_harga');
        $jumlahTransaksi = $transactions->count();

        $rekapMetodeBayar = $transactions
            ->groupBy(fn ($trx) => $trx->metode_bayar ?: 'tidak_diketahui')
            ->map(fn ($items, $metode) => [
                'metode' => $metode,
                'jumlah' => $items->count(),
                'total' => (int) $items->sum('total_harga'),
            ])
            ->values();

        $rekapKanal = $transactions
            ->groupBy(fn ($trx) => $trx->kanal ?: 'tidak_diketahui')
            ->map(fn ($items, $kanal) => [
                'kanal' => $kanal,
                'jumlah' => $items->count(),
                'total' => (int) $items->sum('total_harga'),
            ])
            ->values();

        $rekapStok = [
            'aman' => $products->filter(fn ($p) => $this->resolveStockStatus($p) === 'Aman')->count(),
            'menipis' => $products->filter(fn ($p) => $this->resolveStockStatus($p) === 'Menipis')->count(),
            'habis' => $products->filter(fn ($p) => $this->resolveStockStatus($p) === 'Habis')->count(),
        ];

        $rekapExpired = [
            'aman' => $products->filter(fn ($p) => $this->resolveExpiredStatus($p) === 'Aman')->count(),
            'segera_expired' => $products->filter(fn ($p) => $this->resolveExpiredStatus($p) === 'Segera Expired')->count(),
            'expired' => $products->filter(fn ($p) => $this->resolveExpiredStatus($p) === 'Sudah Expired')->count(),
        ];

        $categories = Category::orderBy('nama_kategori')->get();

        return compact(
            'transactions',
            'products',
            'transactionFilters',
            'productFilters',
            'totalOmzet',
            'jumlahTransaksi',
            'rekapMetodeBayar',
            'rekapKanal',
            'rekapStok',
            'rekapExpired',
            'categories'
        );
    }

    private function resolveStockStatus(Product $product): string
    {
        if ((int) $product->stok_saat_ini <= 0) {
            return 'Habis';
        }

        if ((int) $product->stok_saat_ini <= (int) $product->stok_minimum) {
            return 'Menipis';
        }

        return 'Aman';
    }

    private function resolveExpiredStatus(Product $product): string
    {
        if (!$product->tanggal_expired) {
            return '-';
        }

        $today = now()->startOfDay();
        $soon = now()->copy()->addDays(7)->endOfDay();
        $exp = $product->tanggal_expired->copy()->startOfDay();

        if ($exp->lt($today)) {
            return 'Sudah Expired';
        }

        if ($exp->lte($soon)) {
            return 'Segera Expired';
        }

        return 'Aman';
    }
}