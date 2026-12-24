<?php

namespace App\Http\Controllers;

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
        $data = $this->buildReportData($request, false);
        $transactions = $data['allTransactions'];
        $products = $data['products'];
        $rekapProduk = $data['rekapProduk'];
        $filename = 'laporan-froshelf-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions, $products, $rekapProduk) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['REKAP PENJUALAN PER PRODUK']);
            fputcsv($handle, ['Kode SKU', 'Nama Produk', 'Qty Terjual', 'Total Omzet']);
            foreach ($rekapProduk as $item) {
                fputcsv($handle, [
                    $item['kode_sku'],
                    $item['nama_produk'],
                    (int) $item['qty_terjual'],
                    (int) $item['total_omzet'],
                ]);
            }

            fputcsv($handle, []);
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
                'PPN (11%)',
                'Total Harga',
            ]);

            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $trx->nomor_transaksi,
                    optional($trx->tanggal)->format('Y-m-d') ?? '-',
                    $trx->kanal,
                    $trx->metode_pengiriman ?? '-',
                    $trx->nama_pemesan ?? ($trx->customer?->nama_pelanggan ?? 'Pelanggan Umum'),
                    $trx->tipe_harga,
                    $trx->metode_bayar,
                    $trx->statusLabel(),
                    (int) ($trx->pajak ?? 0),
                    (int) $trx->total_harga,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['KONDISI STOK & EXPIRED PRODUK']);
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
        $data = $this->buildReportData($request, false);
        $filename = 'laporan-froshelf-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('reports.pdf', [
            'transactions' => $data['allTransactions'],
            'products' => $data['products'],
            'rekapProduk' => $data['rekapProduk'],
            'rekapKanal' => $data['rekapKanal'],
            'totalOmzet' => $data['totalOmzet'],
            'jumlahTransaksi' => $data['jumlahTransaksi'],
            'tunaiTotal' => $data['tunaiTotal'],
            'transferTotal' => $data['transferTotal'],
            'transferCount' => $data['transferCount'],
            'qrisTotal' => $data['qrisTotal'],
            'qrisCount' => $data['qrisCount'],
            'rekapStok' => $data['rekapStok'],
            'rekapExpired' => $data['rekapExpired'],
            'tanggalDari' => $data['tanggalDari'],
            'tanggalSampai' => $data['tanggalSampai'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    private function buildReportData(Request $request, bool $paginate = true): array
    {
        $tanggalDari = $request->query('tanggal_dari');
        $tanggalSampai = $request->query('tanggal_sampai');
        $kanal = (string) $request->query('kanal', '');
        $metodeBayar = (string) $request->query('metode_bayar', '');

        $query = Transaction::with(['customer', 'details.product'])
            ->where('status', '!=', 'dibatalkan')
            ->latest('tanggal')
            ->latest('id');

        if (! empty($tanggalDari)) {
            $query->whereDate('tanggal', '>=', $tanggalDari);
        }

        if (! empty($tanggalSampai)) {
            $query->whereDate('tanggal', '<=', $tanggalSampai);
        }

        if (in_array($kanal, ['toko', 'wa', 'web'], true)) {
            $query->where('kanal', $kanal);
        }

        if (in_array($metodeBayar, ['tunai', 'transfer', 'qris'], true)) {
            $query->where('metode_bayar', $metodeBayar);
        }

        $allTransactions = (clone $query)->get();
        $transactions = $paginate ? $query->paginate(10)->withQueryString() : $allTransactions;

        $totalOmzet = (int) $allTransactions->sum('total_harga');
        $totalPajak = (int) $allTransactions->sum('pajak');
        $jumlahTransaksi = $allTransactions->count();

        $tunaiItems = $allTransactions->where('metode_bayar', 'tunai');
        $transferItems = $allTransactions->where('metode_bayar', 'transfer');
        $qrisItems = $allTransactions->where('metode_bayar', 'qris');

        $tunaiTotal = (int) $tunaiItems->sum('total_harga');
        $transferTotal = (int) $transferItems->sum('total_harga');
        $transferCount = $transferItems->count();
        $qrisTotal = (int) $qrisItems->sum('total_harga');
        $qrisCount = $qrisItems->count();

        $rekapKanal = $allTransactions
            ->groupBy(fn ($trx) => $trx->kanal ?: 'toko')
            ->map(fn ($items, $key) => [
                'kanal' => $key,
                'jumlah' => $items->count(),
                'total' => (int) $items->sum('total_harga'),
            ])
            ->values();

        $rekapProduk = $allTransactions
            ->flatMap(fn ($trx) => $trx->details)
            ->groupBy('product_id')
            ->map(function ($items) {
                $product = $items->first()?->product;

                return [
                    'kode_sku' => $product?->kode_sku ?? '-',
                    'nama_produk' => $product?->nama_produk ?? 'Produk Terhapus',
                    'qty_terjual' => (int) $items->sum('qty'),
                    'total_omzet' => (int) $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('total_omzet')
            ->values();

        $products = Product::with('category')->orderBy('tanggal_expired')->get();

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

        return compact(
            'transactions',
            'allTransactions',
            'products',
            'rekapProduk',
            'rekapKanal',
            'totalOmzet',
            'totalPajak',
            'jumlahTransaksi',
            'tunaiTotal',
            'transferTotal',
            'transferCount',
            'qrisTotal',
            'qrisCount',
            'rekapStok',
            'rekapExpired',
            'tanggalDari',
            'tanggalSampai'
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
        if (! $product->tanggal_expired) {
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
