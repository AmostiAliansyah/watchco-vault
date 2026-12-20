<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WATCHCO VAULT - Inventory</title>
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
        }
        .logo-text span { color: #787272; }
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
        .btn-gold, .btn-dark-gold {
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            font-weight: 600;
            border-radius: 0;
            transition: 0.3s;
            padding: 8px 20px;
            text-decoration: none;
        }
        .btn-gold:hover, .btn-dark-gold:hover,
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
        .btn-warning {
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            border-radius: 0;
        }
        .btn-warning:hover {
            background-color: #d4af37;
            color: #030303;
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
        }
        .admin-input:focus {
            outline: none;
            border-color: #d4af37;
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
            <h2>The Master Collection</h2>
            <div class="d-flex align-items-center gap-4">
                <a href="/logout" style="color: #ff4d4d; text-decoration: none; font-size: 0.75rem; font-weight: bold; letter-spacing: 1.5px; border: 1px solid #ff4d4d; padding: 6px 15px;">
                    <iconify-icon icon="fluent:sign-out-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon> LOGOUT
                </a>
                <div class="logo-text">WATCHCO<span>VAULT</span></div>
            </div>
        </div>
        
        <!-- Area Tombol Aksi & Search/Sort -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.create') }}" class="btn btn-gold">+ ADD MASTERPIECE</a>
                <a href="/add-collector" class="btn btn-dark-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:person-add-16-regular" style="font-size: 1.2rem; margin-right: 6px;"></iconify-icon>
                    AUTHORIZE NEW COLLECTOR
                </a>
                <div class="dropdown">
                    <button class="btn btn-gold dropdown-toggle d-flex align-items-center" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <iconify-icon icon="fluent:arrow-download-16-regular" style="font-size: 1.2rem; margin-right: 6px;"></iconify-icon>
                        EXPORT DATA
                    </button>
                    <ul class="dropdown-menu dropdown-menu-vault" aria-labelledby="exportDropdown">
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('products.export.pdf') }}">
                                <span>Export PDF</span>
                                <span class="export-ext">.PDF</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('products.export.xlsx') }}">
                                <span>Export Excel</span>
                                <span class="export-ext">.XLSX</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-vault d-flex align-items-center justify-content-between" href="{{ route('products.export') }}">
                                <span>Export CSV</span>
                                <span class="export-ext">.CSV</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <a href="{{ route('admin.orders') }}" class="btn btn-dark-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:receipt-16-regular" style="font-size: 1.2rem; margin-right: 6px;"></iconify-icon>
                    DATA PENJUALAN
                </a>
                <a href="{{ route('admin.collectors') }}" class="btn btn-dark-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:people-16-regular" style="font-size: 1.2rem; margin-right: 6px;"></iconify-icon>
                    MANAGE COLLECTORS
                </a>
            </div>

            <!-- Form Search & Sort Admin -->
            <form action="{{ route('products.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="admin-input" placeholder="Cari merk / tipe...">
                <select name="sort" class="admin-input" onchange="this.form.submit()">
                    <option value="id_desc" {{ request('sort') == 'id_desc' ? 'selected' : '' }}>Urut: Terbaru</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Termahal</option>
                    <option value="stock_asc" {{ request('sort') == 'stock_asc' ? 'selected' : '' }}>Stok: Tersedikit</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Merk: A - Z</option>
                </select>
                <button type="submit" class="btn btn-gold">CARI</button>
                @if(request('search') || request('sort'))
                    <a href="{{ route('products.index') }}" class="btn btn-danger d-flex align-items-center">RESET</a>
                @endif
            </form>
        </div>
        
        <!-- Tabel Data -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Merk Jam</th>
                    <th>Tipe Jam</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td style="color: #d4af37; font-weight: bold;">{{ $product->merk_jam }}</td>
                    <td>{{ $product->tipe_jam }}</td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>
                        @if($product->stok > 0)
                            {{ $product->stok }}
                        @else
                            <span style="color: #ff4d4d; font-weight: bold;">SOLD OUT</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">EDIT</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus jam tangan sultan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">DELETE</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: #787272;">Koleksi tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination Admin -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div style="color: #787272; font-size: 0.85rem;">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} koleksi
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>