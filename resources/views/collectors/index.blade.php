<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WATCHCO VAULT - Manage Collectors</title>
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
        .vault-success {
            background-color: #100f0b;
            border: 1px solid #d4af37;
            color: #d4af37;
            padding: 12px 18px;
            font-size: 0.85rem;
            margin-bottom: 20px;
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
        .btn-gold:hover {
            background-color: #d4af37;
            color: #030303;
        }
        .btn-upgrade {
            background-color: #d4af37;
            color: #030303;
            border: 1px solid #d4af37;
            font-weight: 700;
            border-radius: 0;
            font-size: 0.72rem;
            letter-spacing: 0.8px;
            padding: 6px 12px;
            transition: 0.25s;
        }
        .btn-upgrade:hover {
            background-color: transparent;
            color: #d4af37;
        }
        .btn-revoke {
            background-color: transparent;
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
            border-radius: 0;
            font-size: 0.72rem;
            letter-spacing: 0.8px;
            padding: 6px 12px;
            transition: 0.25s;
        }
        .btn-revoke:hover {
            background-color: #ff4d4d;
            color: #000;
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
        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #d4af37;
            border: 1px solid #d4af37;
            padding: 3px 10px;
            font-size: 0.68rem;
            letter-spacing: 1px;
        }
        .badge-standard {
            display: inline-block;
            color: #999;
            border: 1px solid #444;
            padding: 3px 10px;
            font-size: 0.68rem;
            letter-spacing: 1px;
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
            <h2>Collector Directory</h2>
            <div class="d-flex align-items-center gap-4">
                <a href="/logout" style="color: #ff4d4d; text-decoration: none; font-size: 0.75rem; font-weight: bold; letter-spacing: 1.5px; border: 1px solid #ff4d4d; padding: 6px 15px;">
                    <iconify-icon icon="fluent:sign-out-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon> LOGOUT
                </a>
                <a href="{{ route('products.index') }}" class="logo-text">WATCHCO<span>VAULT</span></a>
            </div>
        </div>

        @if(session('success'))
            <div class="vault-success">
                <iconify-icon icon="fluent:checkmark-circle-16-regular" style="vertical-align: text-bottom; margin-right: 6px;"></iconify-icon>
                {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan Role -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Verified Collectors</div>
                    <div class="stat-value">{{ $totalVerified }} Akun</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Standard Members</div>
                    <div class="stat-value" style="color: #bbb;">{{ $totalMembers }} Akun</div>
                </div>
            </div>
        </div>

        <!-- Navigasi & Search/Filter -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.index') }}" class="btn btn-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:arrow-left-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                    INVENTORY
                </a>
                <a href="{{ route('admin.orders') }}" class="btn btn-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:receipt-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                    DATA PENJUALAN
                </a>
                <a href="/add-collector" class="btn btn-gold d-flex align-items-center">
                    <iconify-icon icon="fluent:person-add-16-regular" style="font-size: 1.1rem; margin-right: 6px;"></iconify-icon>
                    + AUTHORIZE NEW
                </a>
            </div>

            <form action="{{ route('admin.collectors') }}" method="GET" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" value="{{ request('search') }}" class="admin-input" placeholder="Cari nama / ID / email...">
                <select name="role" class="admin-input" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>Standard Member</option>
                    <option value="verified" {{ request('role') == 'verified' ? 'selected' : '' }}>Verified Collector</option>
                </select>
                <button type="submit" class="btn btn-gold">CARI</button>
                @if(request('search') || request('role'))
                    <a href="{{ route('admin.collectors') }}" class="btn btn-danger d-flex align-items-center">RESET</a>
                @endif
            </form>
        </div>

        <!-- Tabel Kolektor -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Member ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collectors as $collector)
                <tr>
                    <td style="font-family: monospace; color: #d4af37; font-weight: bold;">{{ $collector->member_id }}</td>
                    <td>{{ $collector->name }}</td>
                    <td style="color: #aaa; font-size: 0.85rem;">{{ $collector->email }}</td>
                    <td>
                        @if($collector->role === 'verified')
                            <span class="badge-verified">
                                <iconify-icon icon="fluent:checkmark-starburst-16-filled"></iconify-icon>
                                VERIFIED COLLECTOR
                            </span>
                        @else
                            <span class="badge-standard">STANDARD MEMBER</span>
                        @endif
                    </td>
                    <td style="font-size: 0.85rem; color: #aaa;">
                        {{ $collector->created_at ? $collector->created_at->format('d M Y') : '-' }}
                    </td>
                    <td>
                        <form action="{{ route('collectors.toggle', $collector->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ubah status verifikasi {{ $collector->member_id }}?');">
                            @csrf
                            @method('PATCH')
                            @if($collector->role === 'member')
                                <button type="submit" class="btn-upgrade">UPGRADE TO VERIFIED</button>
                            @else
                                <button type="submit" class="btn-revoke">REVOKE TO STANDARD</button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: #787272;">Belum ada kolektor terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div style="color: #787272; font-size: 0.85rem;">
                Menampilkan {{ $collectors->firstItem() ?? 0 }} - {{ $collectors->lastItem() ?? 0 }} dari {{ $collectors->total() }} kolektor
            </div>
            <div>
                {{ $collectors->links() }}
            </div>
        </div>
    </div>
</body>
</html>