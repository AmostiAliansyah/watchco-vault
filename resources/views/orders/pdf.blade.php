<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>WatchCo Vault - Sales Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111111;
            margin: 0;
            padding: 15px;
        }
        .header-box {
            background-color: #030303;
            color: #ffffff;
            padding: 16px 20px;
            border-bottom: 3px solid #d4af37;
            margin-bottom: 16px;
        }
        .brand-logo {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #d4af37;
        }
        .brand-logo span {
            color: #9e9e9e;
        }
        .report-title {
            font-size: 13px;
            margin-top: 4px;
            color: #ffffff;
        }
        .report-meta {
            font-size: 10px;
            color: #cccccc;
            text-align: right;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary-table td {
            border: 1px solid #d4af37;
            background-color: #f9f6ee;
            padding: 8px 12px;
            width: 50%;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #666666;
            letter-spacing: 0.5px;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #030303;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table thead th {
            background-color: #030303;
            color: #d4af37;
            border: 1px solid #030303;
            padding: 8px 7px;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
        }
        .data-table tbody td {
            border: 1px solid #cccccc;
            padding: 7px;
            font-size: 10px;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        .total-row td {
            background-color: #f4efe0;
            border: 1px solid #b8962e;
            font-weight: bold;
            padding: 8px 7px;
            font-size: 10px;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .brand-cell { font-weight: bold; color: #8a6d1b; }
        .mono { font-family: DejaVu Sans Mono, monospace; font-size: 9px; }
        .footer {
            margin-top: 16px;
            font-size: 9px;
            color: #777777;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="border: none; padding: 0;">
                    <div class="brand-logo">WATCHCO<span>VAULT</span></div>
                    <div class="report-title">Laporan Penjualan - Sales &amp; Acquisition Log</div>
                </td>
                <td class="report-meta" style="border: none; padding: 0;">
                    Dicetak: {{ date('d M Y, H:i') }} WIB<br>
                    Dokumen Internal Curator
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ number_format($totalOrders, 0, ',', '.') }} Unit</div>
            </td>
            <td>
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Invoice</th>
                <th style="width: 15%;">Pembeli</th>
                <th class="text-center" style="width: 10%;">Member ID</th>
                <th style="width: 11%;">Merk Jam</th>
                <th style="width: 15%;">Tipe Jam</th>
                <th class="text-right" style="width: 13%;">Total Harga (Rp)</th>
                <th class="text-center" style="width: 8%;">Status</th>
                <th class="text-center" style="width: 12%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
            <tr>
                <td class="mono">{{ $o->invoice_code }}</td>
                <td>{{ $o->user->name ?? 'User Dihapus' }}</td>
                <td class="text-center mono">{{ $o->user->member_id ?? '-' }}</td>
                <td class="brand-cell">{{ $o->product->merk_jam ?? 'Produk Dihapus' }}</td>
                <td>{{ $o->product->tipe_jam ?? '-' }}</td>
                <td class="text-right">{{ number_format($o->total_harga, 0, ',', '.') }}</td>
                <td class="text-center">{{ strtoupper($o->status) }}</td>
                <td class="text-center">{{ $o->created_at ? $o->created_at->format('d M Y, H:i') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada data penjualan.</td>
            </tr>
            @endforelse
            @if($orders->count() > 0)
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PENDAPATAN</td>
                <td class="text-right">{{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td colspan="2" class="text-center">{{ number_format($totalOrders, 0, ',', '.') }} Transaksi</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        WatchCo Vault Sales Report &bull; {{ date('Y') }}
    </div>
</body>
</html>