<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan FroShelf</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 18px;
        }
        h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            color: #0f172a;
        }
        .meta {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 12px;
        }
        h2 {
            font-size: 12px;
            margin: 14px 0 6px 0;
            color: #0f172a;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
        }
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .summary-grid td {
            width: 25%;
            border: 1px solid #e2e8f0;
            padding: 7px;
            vertical-align: top;
            background: #f8fafc;
        }
        .summary-title {
            font-size: 8.5px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.data th {
            background: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-align: left;
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            font-size: 9px;
        }
        table.data td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            font-size: 9px;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .uppercase {
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <h1>Rekap Laporan FroShelf</h1>
    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        @if(!empty($transactionFilters['tanggal_dari']) || !empty($transactionFilters['tanggal_sampai']))
            | Periode: {{ $transactionFilters['tanggal_dari'] ?? 'Awal' }} s/d {{ $transactionFilters['tanggal_sampai'] ?? 'Sekarang' }}
        @endif
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-title">Total Omzet</div>
                <div class="summary-value">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</div>
                <div>{{ $jumlahTransaksi }} transaksi</div>
            </td>
            <td>
                <div class="summary-title">Status Stok Produk</div>
                <div>Aman: <strong>{{ $rekapStok['aman'] }}</strong></div>
                <div>Menipis: <strong>{{ $rekapStok['menipis'] }}</strong></div>
                <div>Habis: <strong>{{ $rekapStok['habis'] }}</strong></div>
            </td>
            <td>
                <div class="summary-title">Status Expired Produk</div>
                <div>Aman (&gt; 7 hr): <strong>{{ $rekapExpired['aman'] }}</strong></div>
                <div>Segera (&le; 7 hr): <strong>{{ $rekapExpired['segera_expired'] }}</strong></div>
                <div>Expired: <strong>{{ $rekapExpired['expired'] }}</strong></div>
            </td>
            <td>
                <div class="summary-title">Rekap Metode Bayar</div>
                @forelse($rekapMetodeBayar as $row)
                    <div><span class="uppercase">{{ $row['metode'] }}</span> ({{ $row['jumlah'] }}): <strong>Rp{{ number_format($row['total'], 0, ',', '.') }}</strong></div>
                @empty
                    <div>Tidak ada data</div>
                @endforelse
            </td>
        </tr>
    </table>

    <h2>Rekap per Kanal</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Kanal</th>
                <th class="text-right">Jumlah Transaksi</th>
                <th class="text-right">Total Omzet</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapKanal as $row)
                <tr>
                    <td>{{ $row['kanal'] === 'wa' ? 'WhatsApp' : ($row['kanal'] === 'kasir' ? 'Toko (Kasir)' : strtoupper($row['kanal'])) }}</td>
                    <td class="text-right">{{ $row['jumlah'] }}</td>
                    <td class="text-right">Rp{{ number_format($row['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Transaksi ({{ $transactions->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Tanggal</th>
                <th>Kanal</th>
                <th>Pemesan</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td>{{ $trx->nomor_transaksi }}</td>
                    <td>{{ optional($trx->tanggal)->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $trx->kanal === 'wa' ? 'WhatsApp' : 'Toko' }}</td>
                    <td>{{ $trx->nama_pemesan ?? ($trx->customer?->nama_pelanggan ?? 'Umum') }}</td>
                    <td class="uppercase">{{ $trx->metode_bayar ?? '-' }}</td>
                    <td>{{ $trx->statusLabel() }}</td>
                    <td class="text-right">Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Stok &amp; Expired Produk ({{ $products->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th class="text-right">Stok</th>
                <th class="text-right">Min</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $prod)
                <tr>
                    <td>{{ $prod->kode_sku }}</td>
                    <td>{{ $prod->nama_produk }}</td>
                    <td>{{ $prod->category?->nama_kategori ?? '-' }}</td>
                    <td>{{ $prod->lokasi_penyimpanan }}</td>
                    <td class="text-right">{{ $prod->stok_saat_ini }}</td>
                    <td class="text-right">{{ $prod->stok_minimum }}</td>
                    <td>{{ optional($prod->tanggal_expired)->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>