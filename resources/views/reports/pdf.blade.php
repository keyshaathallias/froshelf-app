<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan FroShelf</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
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
            text-align: left;
            padding: 6px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }
        table.data td {
            padding: 5px 6px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <h1>Rekap Laporan FroShelf — Frozen Shelly</h1>
    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        @if(!empty($tanggalDari) || !empty($tanggalSampai))
            | Periode: {{ $tanggalDari ?? 'Awal' }} s/d {{ $tanggalSampai ?? 'Sekarang' }}
        @endif
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-title">Total Omzet</div>
                <div class="summary-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                <div>{{ $jumlahTransaksi }} transaksi</div>
            </td>
            <td>
                <div class="summary-title">Tunai (Laci Kasir)</div>
                <div class="summary-value">Rp {{ number_format($tunaiTotal, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-title">Transfer Bank ({{ $transferCount }})</div>
                <div class="summary-value">Rp {{ number_format($transferTotal, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-title">QRIS ({{ $qrisCount }})</div>
                <div class="summary-value">Rp {{ number_format($qrisTotal, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <h2>Rekap Penjualan per Produk ({{ $rekapProduk->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th class="text-right">Qty Terjual</th>
                <th class="text-right">Total Omzet</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapProduk as $item)
                <tr>
                    <td>{{ $item['kode_sku'] }}</td>
                    <td>{{ $item['nama_produk'] }}</td>
                    <td class="text-right">{{ $item['qty_terjual'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['total_omzet'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada penjualan produk.</td>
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
                    <td>{{ $trx->nama_pemesan ?? ($trx->customer?->nama_pelanggan ?? 'Pelanggan Umum') }}</td>
                    <td>{{ strtoupper((string) $trx->metode_bayar) }}</td>
                    <td>{{ $trx->statusLabel() }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
