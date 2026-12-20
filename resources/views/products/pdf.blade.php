<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>WatchCo Vault - Inventory Report</title>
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
            width: 33.33%;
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
        .sold-out { color: #c62828; font-weight: bold; }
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
                    <div class="report-title">Laporan Inventaris - The Master Collection</div>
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
                <div class="summary-label">Total Jenis Koleksi</div>
                <div class="summary-value">{{ number_format($products->count(), 0, ',', '.') }} Item</div>
            </td>
            <td>
                <div class="summary-label">Total Unit Stok</div>
                <div class="summary-value">{{ number_format($totalStok, 0, ',', '.') }} Unit</div>
            </td>
            <td>
                <div class="summary-label">Total Valuasi Inventaris</div>
                <div class="summary-value">Rp {{ number_format($totalValuasi, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">ID</th>
                <th style="width: 16%;">Merk Jam</th>
                <th style="width: 24%;">Tipe Jam</th>
                <th style="width: 14%;">Movement</th>
                <th class="text-right" style="width: 16%;">Harga (Rp)</th>
                <th class="text-center" style="width: 8%;">Stok</th>
                <th class="text-right" style="width: 16%;">Total Valuasi (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr>
                <td class="text-center">{{ $p->id }}</td>
                <td class="brand-cell">{{ $p->merk_jam }}</td>
                <td>{{ $p->tipe_jam }}</td>
                <td>{{ $p->movement ?? '-' }}</td>
                <td class="text-right">{{ number_format($p->harga, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($p->stok > 0)
                        {{ $p->stok }}
                    @else
                        <span class="sold-out">SOLD OUT</span>
                    @endif
                </td>
                <td class="text-right">{{ number_format($p->harga * $p->stok, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data koleksi.</td>
            </tr>
            @endforelse
            @if($products->count() > 0)
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-center">{{ number_format($totalStok, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalValuasi, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        WatchCo Vault Inventory Report &bull; {{ date('Y') }}
    </div>
</body>
</html>