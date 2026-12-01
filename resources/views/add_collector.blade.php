<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Collector - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    
    <style>
        body { background-color: #030303; color: #e0e0e0; font-family: 'Helvetica Neue', Arial, sans-serif; }
        
        h2 { font-family: 'Times New Roman', serif; color: #ffffff; font-style: italic; letter-spacing: 1px; }

        .vault-form { background-color: #030303; border: 1px solid #222222; padding: 40px; border-radius: 5px; margin-top: 20px;}
        
        label { color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem; font-weight: bold; margin-bottom: 8px; }
        
        .form-control-custom { background: transparent; border: none; border-bottom: 1px solid #333; color: #fff; border-radius: 0; padding: 10px 0; font-size: 0.85rem; margin-bottom: 30px; width: 100%; transition: 0.3s; }
        .form-control-custom:focus { outline: none; border-bottom-color: #d4af37; box-shadow: none; }
        .form-control-custom::placeholder { color: #444; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }

        .btn-gold { background-color: transparent; color: #d4af37; border: 1px solid #d4af37; font-weight: 600; border-radius: 0; transition: 0.3s; padding: 12px; width: 100%; letter-spacing: 2px; text-transform: uppercase; }
        .btn-gold:hover { background-color: #d4af37; color: #030303; }

        .back-link { color: #777777; text-decoration: none; font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase; transition: 0.3s; }
        .back-link:hover { color: #d4af37; }
    </style>
</head>
<body>
    <div class="container mt-5" style="max-width: 500px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="/products" class="back-link">+ BACK TO ADMIN PANEL</a>
            <div style="color: #d4af37; font-weight: bold; letter-spacing: 2px; font-size: 1.1rem;">
                WATCHCO<span style="color: #787272;">VAULT</span>
            </div>
        </div>

        <h2 class="text-center">Authorize New Collector</h2>
        <div class="text-center mb-4" style="font-size: 0.7rem; color: #666; letter-spacing: 2px;">ADMINISTRATIVE ACCESS ONLY</div>
        
        <!-- Notifikasi kalau sukses nambahin -->
        @if(session('success'))
            <div class="alert alert-success" style="background-color: #1a2a1a; border-color: #2e5a2e; color: #4caf50;">
                <iconify-icon icon="fluent:checkmark-circle-16-regular"></iconify-icon> {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi kalau error (misal ID kembar) -->
        @if ($errors->any())
            <div class="alert alert-danger" style="background-color: #2a1a1a; border-color: #5a2e2e; color: #ff4d4d;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="vault-form">
            <form action="/store-collector" method="POST">
                @csrf 
                
                <div>
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control-custom" required placeholder="Contoh: Budi Sultan">
                </div>
                
                <div>
                    <label>Collector ID / Member ID</label>
                    <input type="text" name="member_id" class="form-control-custom" required placeholder="Contoh: ID-8888X">
                </div>
                
                <div>
                    <label>Access Key (Passcode)</label>
                    <input type="password" name="password" class="form-control-custom" required placeholder="Set Passcode Rahasia">
                </div>
                
                <button type="submit" class="btn-gold mt-2">AUTHORIZE COLLECTOR</button>
            </form>
        </div>
    </div>
</body>
</html>