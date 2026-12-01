<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->tipe_jam }} - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    
    <style>
        body {
            background-color: #030303;
            color: #ffffff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        /* Navbar Detail */
        .detail-nav {
            padding: 20px 0;
            border-bottom: 1px solid #222;
            margin-bottom: 40px;
        }
        .back-link {
            color: #777;
            text-decoration: none;
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .back-link:hover { color: #d4af37; }
        .logo-text { color: #d4af37; font-weight: bold; letter-spacing: 2px; font-size: 0.9rem; }
        .logo-text span { color: #ffffff; }

        /* Area Foto */
        .image-box {
            background-color: #141313;
            border: 1px solid #222;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            height: 100%;
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .image-box img { max-width: 100%; max-height: 400px; object-fit: contain; }

        /* Detail Jam */
        .brand { color: #d4af37; font-weight: bold; letter-spacing: 1px; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px; }
        .model { font-family: 'Times New Roman', serif; font-style: italic; font-size: 2.5rem; letter-spacing: 1px; margin-bottom: 10px; text-transform: uppercase; }
        .price { color: #888; font-size: 0.9rem; letter-spacing: 0.5px; margin-bottom: 10px; }
        .stock-badge { display: inline-block; font-size: 0.7rem; letter-spacing: 1px; padding: 4px 10px; border: 1px solid #333; color: #d4af37; text-transform: uppercase; margin-bottom: 30px; }
        
        /* Ikon Fitur Cepat */
        .quick-specs .spec-item { margin-bottom: 25px; }
        .quick-specs iconify-icon { font-size: 1.5rem; color: #777; margin-bottom: 5px; }
        .spec-title { font-size: 0.65rem; color: #777; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 2px; }
        .spec-value { font-size: 1rem; font-weight: bold; text-transform: uppercase; }

        /* Spesifikasi Lengkap */
        .specs-header { text-align: center; font-size: 0.75rem; color: #777; letter-spacing: 1px; margin: 50px 0 30px; text-transform: uppercase; }
        .spec-line { border-bottom: 1px solid #222; padding-bottom: 8px; margin-bottom: 15px; }
        .spec-line .label { font-size: 0.7rem; font-weight: bold; color: #ccc; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 5px; }
        .spec-line .value { font-size: 0.85rem; color: #999; text-transform: uppercase; }

        /* Tombol Order */
        .btn-order {
            background-color: #e0e0e0;
            color: #000;
            width: 100%;
            padding: 15px;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 0.85rem;
            border-radius: 4px;
            border: none;
            margin-top: 30px;
            margin-bottom: 60px;
            transition: 0.3s;
        }
        .btn-order:hover { background-color: #d4af37; color: #fff; }
        .btn-soldout {
            background-color: #1a1a1a;
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
            width: 100%;
            padding: 15px;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 0.85rem;
            border-radius: 4px;
            margin-top: 30px;
            margin-bottom: 60px;
            cursor: not-allowed;
        }

        /* Similar Masterpieces */
        .similar-title { text-align: center; font-size: 1.2rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 30px; }
        .watch-card { background-color: #121212; border-radius: 8px; overflow: hidden; border: 1px solid #1a1a1a; transition: 0.3s; text-decoration: none; display: block; }
        .watch-card:hover { border-color: #d4af37; transform: translateY(-5px); }
        .watch-card .img-wrap { background-color: #1a1a1a; padding: 20px; text-align: center; height: 220px; display: flex; align-items: center; justify-content: center; }
        .watch-card .img-wrap img { max-height: 100%; max-width: 100%; object-fit: contain; }
        .watch-card .details { padding: 15px; }
        .watch-card .b-text { color: #d4af37; font-size: 0.6rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 3px; }
        .watch-card .m-text { font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase; color: #fff; }
    </style>
</head>
<body>

    <div class="container" style="max-width: 900px;">
        <!-- Navbar -->
        <div class="d-flex justify-content-between align-items-center detail-nav">
            <a href="/home" class="back-link">+ BACK TO VAULT</a>
            <div class="logo-text">WATCHCO<span>VAULT</span></div>
        </div>

        <!-- Detail Produk -->
        <div class="row mb-4">
            <!-- Sisi Kiri: Gambar -->
            <div class="col-md-5 mb-4">
                <div class="image-box">
                    @if($product->gambar)
                        <img src="{{ asset('images/' . $product->gambar) }}" alt="{{ $product->merk_jam }}">
                    @else
                        <div style="color: #d4af37; font-family: 'Times New Roman', serif; font-style: italic; font-size: 1.8rem; letter-spacing: 3px;">
                            {{ strtoupper($product->merk_jam) }}
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Sisi Kanan: Info & Quick Specs -->
            <div class="col-md-7 ps-md-5">
                <div class="brand">{{ $product->merk_jam }}</div>
                <div class="model">{{ $product->tipe_jam }}</div>
                <div class="price">IDR {{ number_format($product->harga, 0, ',', '.') }}</div>
                <div class="stock-badge">
                    @if($product->stok > 0)
                        VAULT AVAILABILITY: {{ $product->stok }} UNIT(S)
                    @else
                        <span style="color: #ff4d4d;">OUT OF VAULT STOCK</span>
                    @endif
                </div>

                <div class="row quick-specs mt-2">
                    <div class="col-6 spec-item">
                        <iconify-icon icon="fluent:settings-16-regular"></iconify-icon>
                        <div class="spec-title">MOVEMENT</div>
                        <div class="spec-value">{{ $product->movement ?? '-' }}</div>
                    </div>
                    <div class="col-6 spec-item">
                        <iconify-icon icon="fluent:clock-16-regular"></iconify-icon>
                        <div class="spec-title">STYLE</div>
                        <div class="spec-value">{{ $product->style ?? '-' }}</div>
                    </div>
                    <div class="col-6 spec-item">
                        <iconify-icon icon="fluent:circle-16-regular"></iconify-icon>
                        <div class="spec-title">DIAMETER</div>
                        <div class="spec-value">{{ $product->diameter ?? '-' }}</div>
                    </div>
                    <div class="col-6 spec-item">
                        <iconify-icon icon="fluent:timer-16-regular"></iconify-icon>
                        <div class="spec-title">REF NUMBER</div>
                        <div class="spec-value">{{ $product->ref_number ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spesifikasi Lengkap -->
        <div class="specs-header">SPECIFICATIONS</div>
        
        <div class="row mb-4">
            <!-- Kolom 1 -->
            <div class="col-md-4">
                <div class="spec-line">
                    <div class="label">GENDER</div><div class="value">{{ $product->gender ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">WATER RESISTANCE</div><div class="value">{{ $product->water_resistance ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">POWER RESERVE</div><div class="value">{{ $product->power_reserve ?? '-' }}</div>
                </div>
            </div>
            <!-- Kolom 2 -->
            <div class="col-md-4">
                <div class="spec-line">
                    <div class="label">DIAMETER</div><div class="value">{{ $product->diameter ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">CALIBRE</div><div class="value">{{ $product->calibre ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">STRAP</div><div class="value">{{ $product->strap ?? '-' }}</div>
                </div>
            </div>
            <!-- Kolom 3 -->
            <div class="col-md-4">
                <div class="spec-line">
                    <div class="label">MATERIAL</div><div class="value">{{ $product->material ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">FUNCTION</div><div class="value">{{ $product->function ?? '-' }}</div>
                </div>
                <div class="spec-line">
                    <div class="label">DIAL</div><div class="value">{{ $product->dial ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Tombol ORDER dengan pengecekan stok -->
        @if($product->stok > 0)
            <a href="{{ route('checkout', $product->id) }}" class="btn-order d-block text-center text-decoration-none" style="box-sizing: border-box;">ACQUIRE MASTERPIECE</a>
        @else
            <div class="btn-soldout text-center">CURRENTLY UNAVAILABLE (SOLD OUT)</div>
        @endif

        <!-- Similar Masterpieces -->
        <div class="similar-title">SIMILAR MASTERPIECES</div>
        <div class="row g-3 mb-5">
            @foreach($similar_products as $sim)
            <div class="col-md-4">
                <a href="/detail/{{ $sim->id }}" class="watch-card">
                    <div class="img-wrap">
                        @if($sim->gambar)
                            <img src="{{ asset('images/' . $sim->gambar) }}" alt="{{ $sim->merk_jam }}">
                        @else
                            <div style="color: #d4af37; font-family: 'Times New Roman', serif; font-style: italic; font-size: 1.2rem; letter-spacing: 2px;">
                                {{ strtoupper($sim->merk_jam) }}
                            </div>
                        @endif
                    </div>
                    <div class="details">
                        <div class="b-text">{{ $sim->merk_jam }}</div>
                        <div class="m-text">{{ $sim->tipe_jam }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

    </div>
</body>
</html>