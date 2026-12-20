<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WATCHCO VAULT - Data Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    
    <style>
        body {
            background-color: #030303;
            color: #e0e0e0;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        h2 {
            font-family: 'Times New Roman', serif;
            color: #ffffff;
            font-style: italic;
            letter-spacing: 1px;
        }
        .logo-text {
            color: #d4af37;
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 1.2rem;
            text-decoration: none;
        }
        .logo-text span { color: #787272; }
        .stat-card {
            background-color: #0a0a0a;
            border: 1px solid #222;
            padding: 18px 22px;
        }
        .stat-label {
            color: #888;
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .stat-value {
            color: #d4af37;
            font-size: 1.4rem;
            font-weight: bold;
            font-family: 'Times New Roman', serif;
        }
        .table {
            color: #e0e0e0 !important;
            border-color: #333333 !important;
        }
        .table th, .table td {
            background-color: #030303 !important;
            border-color: #222222 !important;
            vertical-align: middle;
            color: #e0e0e0 !important;
        }
        .table thead th {
            background-color: #030303 !important;
            color: #d4af37 !important;
            border-bottom: 2px solid #d4af37 !important;
            font-weight: normal;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .btn-gold {
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            font-weight: 600;
            border-radius: 0;
            transition: 0.3s;
            padding: 8px 20px;
            text-decoration: none;
        }
        .btn-gold:hover,
        .btn-gold.show, .btn-gold:active {
            background-color: #d4af37 !important;
            color: #030303 !important;
            border-color: #d4af37 !important;
        }
        .btn-gold.dropdown-toggle::after {
            margin-left: 8px;
        }
        .dropdown-menu-vault {
            background-color: #0a0a0a;
            border: 1px solid #d4af37;
            border-radius: 0;
            padding: 4px 0;
            min-width: 195px;
            margin-top: 2px;
        }
        .dropdown-item-vault {
            color: #e0e0e0;
            font-size: 0.82rem;
            letter-spacing: 0.8px;
            padding: 10px 16px;
            transition: 0.2s;
        }
        .export-ext {
            font-family: monospace;
            font-size: 0.7rem;
            color: #d4af37;
            border: 1px solid #444;
            padding: 1px 6px;
        }
        .dropdown-item-vault:hover, .dropdown-item-vault:focus {
            background-color: #d4af37;
            color: #030303;
        }
        .dropdown-item-vault:hover .export-ext, .dropdown-item-vault:focus .export-ext {
            color: #030303;
            border-color: #030303;
        }
        .btn-danger {
            background-color: transparent;
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
            border-radius: 0;
        }
        .btn-danger:hover {
            background-color: #ff4d4d;
            color: #000;
        }
        .admin-input {
            background-color: #0a0a0a;
            border: 1px solid #333;
            color: #fff;
            padding: 8px 12px;
            font-size: 0.85rem;
            min-width: 240px;
        }
        .admin-input:focus {
            outline: none;
            border-color: #d4af37;
        }
        .status-acquired {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #d4af37;
            border: 1px solid #d4af37;
            padding: 5px 9px 5px 10px;
            font-size: 0.7rem;
            line-height: 1;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .pagination .page-link {
            background-color: #0a0a0a;
            border-color: #333;
            color: #d4af37;
            border-radius: 0 !important;
        }
        .pagination .page-item.active .page-link {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #030303;
            font-weight: bold;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #030303;
            border-color: #222;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sales & Acquisition Log</h2>
            <div class="d-flex align-items-center gap-4">
                <a href="/logout" style="color: #ff4d4d; text-decoration: none; font-size: 0.75rem; font-weight: bold; letter-spacing: 1.5px; border: 1px solid #ff4d4d; padding: 6px 15px;">
                    <iconify-icon icon="fluent:sign-out-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon> LOGOUT
                </a>
                <a href="{{ route('products.index') }}" class="logo-text">WATCHCO<span>VAULT</span></a>
            </div>
        </div>

        <!-- Ringkasan Penjualan -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value">{{ number_format($totalOrders, 0, ',', '.') }} Unit</div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="stat-card">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Navigasi & Search -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.index') }}" class="btn btn-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:arrow-left-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                    INVENTORY
                </a>
                <a href="{{ route('admin.collectors') }}" class="btn btn-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:people-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                    MANAGE COLLECTORS
                </a>
                <div class="dropdown">
                    <button class="btn btn-gold dropdown-toggle d-flex align-items-center" type="button" id="exportOrdersDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <iconify-icon icon="fluent:arrow-download-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                        EXPORT DATA
                    </button>
                    <ul class="dropdown-menu dropdown-menu-vault" aria-labelledby="exportOrdersDropdown">
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('orders.export.pdf') }}">
                                <span>Export PDF</span>
                                <span class="export-ext">.PDF</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('orders.export.xlsx') }}">
                                <span>Export Excel</span>
                                <span class="export-ext">.XLSX</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('orders.export') }}">
                                <span>Export CSV</span>
                                <span class="export-ext">.CSV</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <form action="{{ route('admin.orders') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="admin-input" placeholder="Cari invoice / pembeli / jam...">
                <button type="submit" class="btn btn-gold">CARI</button>
                @if(request('search'))
                    <a href="{{ route('admin.orders') }}" class="btn btn-danger d-flex align-items-center">RESET</a>
                @endif
            </form>
        </div>

        <!-- Tabel Data Penjualan -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pembeli</th>
                    <th>Masterpiece</th>
                    <th>Total Harga</th>
                    <th class="text-center">Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="font-family: monospace; color: #d4af37;">{{ $order->invoice_code }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $order->user->name ?? 'User Dihapus' }}</div>
                        <div style="font-size: 0.75rem; color: #888; font-family: monospace;">{{ $order->user->member_id ?? '-' }}</div>
                    </td>
                    <td>
                        <div style="color: #d4af37; font-weight: bold;">{{ $order->product->merk_jam ?? 'Produk Dihapus' }}</div>
                        <div style="font-size: 0.85rem;">{{ $order->product->tipe_jam ?? '-' }}</div>
                    </td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center"><span class="status-acquired">{{ $order->status }}</span></td>
                    <td style="font-size: 0.85rem; color: #aaa;">
                        {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: #787272;">Belum ada data penjualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div style="color: #787272; font-size: 0.85rem;">
                Menampilkan {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} transaksi
            </div>
            <div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>