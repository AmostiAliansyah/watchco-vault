    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Authentication - WATCHCO VAULT</title>
        
        <!-- Link Bootstrap bawaan sebelumnya -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- TARUH SCRIPT LIBRARY ICONIFY DI SINI -->
        <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
        
        <style>
            body {
                background-color: #030303; /* Latar belakang hitam pekat */
                color: #ffffff;
                font-family: 'Helvetica Neue', Arial, sans-serif;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                position: relative;
                margin: 0;
            }
            
            /* Logo Pojok Kiri Atas */
            .logo-top {
                position: absolute;
                top: 30px;
                left: 40px;
                font-weight: bold;
                letter-spacing: 2px;
                font-size: 0.9rem;
                color: #d4af37; /* Emas */
            }
            .logo-top span { color: #787272; }

            /* Container Tengah untuk Form */
            .auth-container {
                margin: auto; /* Otomatis push ke tengah layar */
                width: 100%;
                max-width: 350px;
                text-align: center;
                padding: 20px;
            }

            /* Ikon & Judul */
            .shield-icon {
                color: #d4af37; /* Emas */
                font-size: 2.2rem;
                margin-bottom: 10px;
            }
            .auth-title {
                font-family: 'Times New Roman', serif;
                font-size: 1.8rem;
                margin-bottom: 5px;
                letter-spacing: 1px;
            }
            .auth-subtitle {
                font-family: monospace;
                font-size: 0.6rem;
                color: #777;
                letter-spacing: 2px;
                margin-bottom: 50px;
            }

            /* Input Form Garis Bawah */
            .form-group {
                text-align: left;
                margin-bottom: 30px;
            }
            .form-group label {
                font-size: 0.7rem;
                color: #888;
                letter-spacing: 1px;
                margin-bottom: 5px;
                display: block;
            }
            .form-control-line {
                background: transparent;
                border: none;
                border-bottom: 1px solid #444;
                color: #fff;
                border-radius: 0;
                padding: 8px 0;
                width: 100%;
                font-size: 0.9rem;
            }
            .form-control-line:focus {
                outline: none;
                border-bottom-color: #d4af37;
            }
            .form-control-line::placeholder {
                color: #444;
            }

            /* Tombol Verifikasi */
            .btn-verify {
                background-color: #e0e0e0;
                color: #030303;
                border: none;
                width: 100%;
                padding: 12px;
                border-radius: 6px;
                font-size: 0.8rem;
                font-weight: bold;
                letter-spacing: 1px;
                margin-top: 10px;
                margin-bottom: 30px;
                transition: 0.3s;
            }
            .btn-verify:hover {
                background-color: #d4af37;
                color: #fff;
            }

            /* Link Kembali */
            .return-link {
                color: #666;
                text-decoration: none;
                font-size: 0.7rem;
                letter-spacing: 1px;
                text-transform: uppercase;
                transition: 0.3s;
            }
            .return-link:hover {
                color: #d4af37;
            }
        </style>
    </head>
    <body>
        <!-- Logo -->
        <div class="logo-top">
            WATCHCO<span>VAULT</span>
        </div>

        <!-- Area Login -->
        <div class="auth-container">
            <div class="shield-icon">
        <iconify-icon icon="fluent:shield-task-16-regular" width="50" height="50"></iconify-icon>
        </div>
            
            <div class="auth-title">Authentication</div>
            <div class="auth-subtitle">AUTHORIZED COLLECTORS ONLY</div>

            <!-- Form Input -->
            <form action="/login-proses" method="POST">
                @csrf
                <div class="form-group">
                    <label>MEMBER ID</label>
                    <input type="text" name="member_id" class="form-control-line" placeholder="Enter ID" required>
                </div>
                <div class="form-group">
                    <label>ACCESS KEY</label>
                    <input type="password" name="password" class="form-control-line" placeholder="••••••" required>
                </div>
                
                <button type="submit" class="btn-verify">VERIFY IDENTITY</button>
            </form>

            <a href="/" class="return-link">RETURN</a>
        </div>
    </body>
    </html>