<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Masterpiece - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Background & Teks Utama */
        body {
            background-color: #030303; 
            color: #e0e0e0; 
            font-family: 'Helvetica Neue', Arial, sans-serif; 
        }
        
        /* Font Judul Mewah */
        h2 {
            font-family: 'Times New Roman', serif;
            color: #ffffff;
            font-style: italic;
            letter-spacing: 1px;
        }

        /* Custom Box Form */
        .vault-form {
            background-color: #030303;
            border: 1px solid #222222;
            padding: 40px;
            border-radius: 5px;
        }

        /* Custom Labels */
        label {
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        /* Custom Kolom Input */
        .form-control {
            background-color: #030303;
            border: 1px solid #333333;
            color: #ffffff; 
            border-radius: 0; 
            padding: 10px 15px;
        }
        .form-control:focus {
            background-color: #030303;
            color: #ffffff;
            border-color: #d4af37; 
            box-shadow: none;
        }
        /* Ubah warna teks placeholder (bayangan) */
        .form-control::placeholder {
            color: #444444;
        }

        /* Custom Tombol Simpan Emas */
        .btn-gold {
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            font-weight: 600;
            border-radius: 0;
            transition: 0.3s;
            padding: 12px;
            width: 100%; 
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .btn-gold:hover {
            background-color: #d4af37;
            color: #030303;
        }

        /* Link Kembali / Back to Vault */
        .back-link {
            color: #777777;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .back-link:hover {
            color: #d4af37;
        }
    </style>
</head>
<body>
    <div class="container mt-5" style="max-width: 600px;">
        <!-- Header (Tombol Back & Logo) -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('products.index') }}" class="back-link">+ BACK TO VAULT</a>
            <div style="color: #d4af37; font-weight: bold; letter-spacing: 2px; font-size: 1.1rem;">
                WATCHCO<span style="color: #787272;">VAULT</span>
            </div>
        </div>

        <h2 class="mb-4 text-center">Add Masterpiece</h2>
        
        <!-- Pesan Error muncul di sini kalau validasi gagal -->
        @if ($errors->any())
            <div class="alert alert-danger" style="background-color: #ff4d4d; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="vault-form">
            <!-- Form udah ditabahin enctype="multipart/form-data" -->
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 
                
                <div class="mb-4">
                    <label>Merk Jam</label>
                    <input type="text" name="merk_jam" class="form-control" required placeholder="Contoh: ROLEX">
                </div>
                <div class="mb-4">
                    <label>Tipe Jam</label>
                    <input type="text" name="tipe_jam" class="form-control" required placeholder="Contoh: SUBMARINER DATE">
                </div>
                <div class="mb-4">
                    <label>Harga (IDR)</label>
                    <input type="number" name="harga" class="form-control" required placeholder="Contoh: 250000000">
                </div>
                <div class="mb-4">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required placeholder="Contoh: 3">
                </div>

                <!-- Bagian 12 Printilan Spesifikasi -->
                <hr style="border-color: #333; margin: 30px 0;">
                <h5 style="color: #d4af37; font-family: 'Times New Roman', serif; font-style: italic; margin-bottom: 20px;">Masterpiece Specifications</h5>
                <div class="row">
                    <div class="col-md-6 mb-3"><label>Movement</label><input type="text" name="movement" class="form-control" placeholder="Contoh: Automatic"></div>
                    <div class="col-md-6 mb-3"><label>Style</label><input type="text" name="style" class="form-control" placeholder="Contoh: Sport"></div>
                    <div class="col-md-6 mb-3"><label>Diameter</label><input type="text" name="diameter" class="form-control" placeholder="Contoh: 39 MM"></div>
                    <div class="col-md-6 mb-3"><label>Ref Number</label><input type="text" name="ref_number" class="form-control" placeholder="Contoh: CBL2188.FT6261"></div>
                    <div class="col-md-6 mb-3"><label>Gender</label><input type="text" name="gender" class="form-control" placeholder="Contoh: Men's"></div>
                    <div class="col-md-6 mb-3"><label>Water Resistance</label><input type="text" name="water_resistance" class="form-control" placeholder="Contoh: 100 M"></div>
                    <div class="col-md-6 mb-3"><label>Calibre</label><input type="text" name="calibre" class="form-control" placeholder="Contoh: TH 20-00"></div>
                    <div class="col-md-6 mb-3"><label>Power Reserve</label><input type="text" name="power_reserve" class="form-control" placeholder="Contoh: 80 HOURS"></div>
                    <div class="col-md-6 mb-3"><label>Material</label><input type="text" name="material" class="form-control" placeholder="Contoh: Titanium"></div>
                    <div class="col-md-6 mb-3"><label>Function</label><input type="text" name="function" class="form-control" placeholder="Contoh: Date, Chronograph"></div>
                    <div class="col-md-6 mb-3"><label>Strap</label><input type="text" name="strap" class="form-control" placeholder="Contoh: Rubber"></div>
                    <div class="col-md-6 mb-3"><label>Dial</label><input type="text" name="dial" class="form-control" placeholder="Contoh: Black & Blue"></div>
                </div>
                <hr style="border-color: #333; margin: 30px 0;">
                
                <!-- Kolom Upload Foto Baru -->
                <div class="mb-4">
                    <label>Upload Foto Jam</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-gold mt-3">SECURE IN VAULT</button>
            </form>
        </div>
    </div>
</body>
</html>