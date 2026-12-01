<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #030303;
            color: #ffffff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            margin: 0;
        }
        
        /* Subtitle Emas Atas */
        .pre-title {
            color: #d4af37;
            font-size: 0.65rem;
            letter-spacing: 2px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
        }
        
        /* Judul Utama */
        .main-title {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            font-size: 3.5rem;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }
        
        /* Garis Pemisah Emas */
        .gold-line {
            width: 80px;
            height: 1px;
            background-color: #d4af37;
            margin: 0 auto 50px auto;
        }
        
        /* Kotak Display Jam */
        .watch-showcase {
            background-color: #e0e0e0; /* Abu-abu terang */
            border-radius: 8px;
            padding: 30px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .watch-showcase.highlight {
            background-color: #ffffff; /* Yang tengah lebih putih */
            transform: scale(1.05); /* Sedikit lebih besar efek pop-out */
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .watch-showcase img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        
        /* Tombol Unlock */
        .btn-unlock {
            background-color: #e0e0e0;
            color: #030303;
            font-weight: 800;
            font-size: 0.8rem;
            letter-spacing: 1px;
            padding: 15px 40px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 60px;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-unlock:hover {
            background-color: #d4af37;
            color: #fff;
        }
        
        /* Logo Footer */
        .footer-logo {
            margin-top: 60px;
            color: #d4af37;
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 0.9rem;
        }
        .footer-logo span {
            color: #787272; /* Warna abu-abu untuk "VAULT" */
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Teks Header -->
        <div class="pre-title">THE PRIVATE COLLECTOR</div>
        <h1 class="main-title">Exclusivity Redefined</h1>
        <div class="gold-line"></div>

        <!-- Etalase Jam Tangan Dinamis -->
        <div class="row justify-content-center g-3 px-4">
            @if(isset($showcase_products) && $showcase_products->count() > 0)
                @foreach($showcase_products as $product)
                    <div class="col-4 col-md-3">
                        <!-- Kotak tengah bakal dapet class 'highlight' -->
                        <div class="watch-showcase {{ $loop->iteration == 2 ? 'highlight' : '' }}">
                            <img src="{{ asset('images/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback kalau database lu masih kosong -->
                <p class="text-muted">No masterpiece available at the moment.</p>
            @endif
        </div>

        <!-- Tombol Menuju Login -->
        <a href="/login" class="btn-unlock">UNLOCK THE VAULT 🔒</a>

        <!-- Footer -->
        <div class="footer-logo">
            WATCHCO<span>VAULT</span>
        </div>
    </div>
</body>
</html>