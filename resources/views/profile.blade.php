<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        body { background-color: #030303; color: #fff; font-family: 'Helvetica Neue', Arial, sans-serif; }
        
        /* Navbar */
        .profile-nav { padding: 20px 0; border-bottom: 1px solid #222; margin-bottom: 40px; }
        .back-link { color: #777; text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; transition: 0.3s; }
        .back-link:hover { color: #d4af37; }
        .logo-text { color: #d4af37; font-weight: bold; letter-spacing: 2px; font-size: 0.9rem; }
        .logo-text span { color: #ffffff; }

        /* Vault Card */
        .vault-card { 
            background: linear-gradient(145deg, #120f04 0%, #030303 100%);
            border: 1px solid #c5a059; 
            border-radius: 8px; 
            padding: 40px; 
            margin-bottom: 30px; 
            position: relative;
        }
        .card-top { display: flex; justify-content: space-between; margin-bottom: 100px; }
        .member-level-label { font-size: 0.65rem; color: #888; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 5px; }
        .member-level { color: #d4af37; font-size: 1rem; font-family: 'Times New Roman', serif; font-style: italic; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
        .vault-card-text { color: #55441b; font-size: 0.85rem; font-weight: bold; letter-spacing: 2px; }
        
        .card-bottom { display: flex; justify-content: space-between; align-items: flex-end; }
        .card-number { font-size: 1.2rem; letter-spacing: 4px; margin-bottom: 10px; font-weight: bold; }
        .id-label { font-size: 0.55rem; color: #666; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 2px; }
        .id-value { font-size: 0.75rem; letter-spacing: 1px; color: #ccc; }
        .member-since { text-align: right; }

        /* Settings Form */
        .settings-box { background-color: #0a0a0a; border-radius: 8px; padding: 40px; margin-bottom: 50px; }
        .section-title { color: #d4af37; font-size: 0.75rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 40px; }
        
        .form-control-custom { background: transparent; border: none; border-bottom: 1px solid #222; color: #fff; border-radius: 0; padding: 10px 0; font-size: 0.85rem; margin-bottom: 30px; width: 100%; transition: 0.3s; }
        .form-control-custom:focus { outline: none; border-bottom-color: #d4af37; box-shadow: none; }
        .form-label-custom { font-size: 0.65rem; color: #666; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 0px; display: block; }
        
        /* Transaction History */
        .history-title { font-size: 0.85rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 30px; display: flex; align-items: center; border-bottom: 1px solid #222; padding-bottom: 15px; }
        .history-title iconify-icon { margin-right: 10px; font-size: 1.2rem; color: #d4af37; }
        
        .history-item { border: 1px solid #222; border-radius: 6px; padding: 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background-color: #0a0a0a; }
        .history-left { display: flex; align-items: center; }
        .history-img { width: 60px; height: 60px; background-color: #1a1a1a; border-radius: 4px; margin-right: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .history-img img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .history-brand { color: #d4af37; font-size: 0.6rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 3px; }
        .history-model { font-size: 0.85rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .history-date { font-size: 0.65rem; color: #666; }
        
        .history-right { text-align: right; }
        .history-price { font-size: 0.85rem; font-weight: bold; margin-bottom: 8px; letter-spacing: 1px; }
        .status-badge { display: inline-flex; align-items: center; border: 1px solid #d4af37; color: #d4af37; font-size: 0.55rem; padding: 4px 10px; border-radius: 20px; letter-spacing: 0.5px; text-transform: uppercase; }
        .status-badge iconify-icon { margin-right: 5px; font-size: 0.8rem; }

        /* Security Note */
        .security-note { display: flex; align-items: center; border: 1px solid #222; padding: 20px; border-radius: 6px; margin-top: 20px; margin-bottom: 60px; }
        .security-note iconify-icon { color: #d4af37; font-size: 1.8rem; margin-right: 20px; }
        .security-note p { margin: 0; font-size: 0.75rem; color: #888; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <!-- Navbar -->
        <div class="d-flex justify-content-between align-items-center profile-nav">
            <a href="/home" class="back-link">+ BACK TO VAULT</a>
            <div class="logo-text">WATCHCO<span>VAULT</span></div>
        </div>

        <!-- Vault Card -->
        <div class="vault-card">
            <div class="card-top">
                <div>
                    <div class="member-level-label">MEMBER LEVEL</div>
                    <div class="member-level">
                        <iconify-icon icon="fluent:sparkle-16-filled" style="margin-right: 5px;"></iconify-icon>
                        APEX SOVEREIGN
                    </div>
                </div>
                <div class="vault-card-text">VAULT CARD</div>
            </div>
            
            <div class="card-bottom">
                <div>
                    <div class="card-number">&bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; {{ strtoupper(substr(auth()->user()->member_id ?? '9921', -4)) }}</div>
                    <div class="id-label">COLLECTOR ID</div>
                    <div class="id-value">{{ strtoupper(auth()->user()->member_id ?? 'ID-9921X') }}</div>
                </div>
                <div class="member-since">
                    <div class="id-label">MEMBER SINCE</div>
                    <div class="id-value" style="color: #888;">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : '2026' }}</div>
                </div>
            </div>
        </div>

        <!-- Settings Form -->
        <div class="settings-box">
            <div class="section-title">COLLECTOR CREDENTIALS</div>
            <div class="mb-3">
                <label class="form-label-custom">FULL NAME</label>
                <input type="text" class="form-control-custom" value="{{ strtoupper(auth()->user()->name) }}" readonly>
            </div>
            <div class="mb-0">
                <label class="form-label-custom">VAULT EMAIL</label>
                <input type="email" class="form-control-custom mb-0" value="{{ auth()->user()->email }}" readonly>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="history-title">
            <iconify-icon icon="fluent:history-16-regular"></iconify-icon>
            ACQUISITION HISTORY ({{ $orders->count() }})
        </div>
        
        @forelse($orders as $order)
            <div class="history-item">
                <div class="history-left">
                    <div class="history-img">
                        @if($order->product && $order->product->gambar)
                            <img src="{{ asset('images/' . $order->product->gambar) }}" alt="{{ $order->product->merk_jam }}">
                        @else
                            <span style="color: #d4af37; font-size: 0.65rem; font-weight: bold;">
                                {{ $order->product ? strtoupper(substr($order->product->merk_jam, 0, 5)) : 'WATCH' }}
                            </span>
                        @endif
                    </div>
                    <div>
                        <div class="history-brand">{{ $order->product->merk_jam ?? 'LUXURY PIECE' }}</div>
                        <div class="history-model">{{ $order->product->tipe_jam ?? 'ARCHIVED MODEL' }}</div>
                        <div class="history-date">Invoice: {{ $order->invoice_code }} | Date: {{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
                <div class="history-right">
                    <div class="history-price">Rp. {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                    <div class="status-badge">
                        <iconify-icon icon="fluent:shield-checkmark-16-regular"></iconify-icon>
                        {{ $order->status }}
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4 mb-4" style="border: 1px dashed #222; border-radius: 6px; color: #666; font-size: 0.8rem;">
                Belum ada riwayat pembelian jam tangan. Silakan jelajahi koleksi di Vault.
            </div>
        @endforelse

        <!-- Security Note -->
        <div class="security-note">
            <iconify-icon icon="fluent:shield-keyhole-16-regular"></iconify-icon>
            <p>All transit and delivery coordinates are strictly confidential. Our armored logistics systems operate under continuous 256-bit surveillance and background screening protocols.</p>
        </div>

    </div>
</body>
</html>