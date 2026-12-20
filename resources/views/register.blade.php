<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Access - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        body {
            background-color: #030303;
            color: #e0e0e0;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }
        .vault-card {
            background-color: #0a0a0a;
            border: 1px solid #222;
            width: 100%;
            max-width: 440px;
            padding: 40px 35px;
        }
        .logo-text {
            color: #d4af37;
            font-weight: bold;
            letter-spacing: 2.5px;
            font-size: 1.1rem;
            text-decoration: none;
        }
        .logo-text span { color: #787272; }
        .page-title {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            color: #fff;
            font-size: 2rem;
            margin-top: 20px;
            margin-bottom: 6px;
        }
        .subtitle {
            color: #777;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            margin-bottom: 28px;
        }
        .form-label {
            color: #999;
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .vault-input {
            background-color: #050505;
            border: 1px solid #333;
            color: #fff;
            border-radius: 0;
            padding: 11px 14px;
            font-size: 0.9rem;
        }
        .vault-input:focus {
            background-color: #050505;
            border-color: #d4af37;
            color: #fff;
            box-shadow: none;
        }
        .btn-gold {
            background-color: #d4af37;
            color: #030303;
            border: 1px solid #d4af37;
            border-radius: 0;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            padding: 12px;
            width: 100%;
            transition: 0.25s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-gold:hover {
            background-color: transparent;
            color: #d4af37;
        }
        .btn-outline-gold {
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            border-radius: 0;
            font-size: 0.72rem;
            letter-spacing: 1.2px;
            padding: 7px 14px;
            transition: 0.25s;
        }
        .btn-outline-gold:hover {
            background-color: #d4af37;
            color: #030303;
        }
        .credential-box {
            border: 1px solid #d4af37;
            background-color: #100f0b;
            padding: 24px 20px;
            text-align: center;
            margin: 22px 0;
        }
        .member-id-display {
            font-family: 'Courier New', monospace;
            font-size: 2rem;
            font-weight: bold;
            color: #d4af37;
            letter-spacing: 3px;
            margin: 8px 0 14px;
        }
        .status-badge {
            display: inline-block;
            border: 1px solid #444;
            color: #aaa;
            font-size: 0.65rem;
            letter-spacing: 1.5px;
            padding: 4px 10px;
            text-transform: uppercase;
        }
        .vault-alert {
            background-color: #1a0b0b;
            border: 1px solid #ff4d4d;
            color: #ff8080;
            font-size: 0.8rem;
            padding: 10px 14px;
            margin-bottom: 20px;
        }
        .footer-link {
            color: #777;
            font-size: 0.8rem;
            text-align: center;
            margin-top: 22px;
        }
        .footer-link a {
            color: #d4af37;
            text-decoration: none;
        }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="vault-card">
        <a href="/" class="logo-text">WATCHCO<span>VAULT</span></a>

        @if(session('generated_member_id'))
            <!-- Tampilan Kartu Kredensial Setelah Register Berhasil -->
            <h1 class="page-title">Vault Access Issued</h1>
            <p class="subtitle">
                Selamat datang, <strong style="color: #fff;">{{ session('registered_name') }}</strong>.
                Simpan Member ID ini untuk masuk ke koleksi kami.
            </p>

            <div class="credential-box">
                <div style="color: #888; font-size: 0.68rem; letter-spacing: 2px; text-transform: uppercase;">
                    Your Member ID
                </div>
                <div id="generated-id" class="member-id-display">
                    {{ session('generated_member_id') }}
                </div>
                <button type="button" id="btn-copy" class="btn-outline-gold" onclick="copyMemberId()">
                    <iconify-icon icon="fluent:copy-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon>
                    COPY ID
                </button>
                <div class="mt-3">
                    <span class="status-badge">Standard Member</span>
                </div>
            </div>

            <p style="color: #777; font-size: 0.76rem; line-height: 1.5; text-align: center; margin-bottom: 22px;">
                Status <strong style="color: #bbb;">Verified Collector</strong> akan aktif setelah akun Anda diverifikasi oleh butik resmi WatchCo Vault.
            </p>

            <a href="{{ route('login', ['member_id' => session('generated_member_id')]) }}" class="btn-gold">
                PROCEED TO LOGIN
            </a>

            <script>
                function copyMemberId() {
                    const idText = document.getElementById('generated-id').innerText.trim();
                    const btn = document.getElementById('btn-copy');

                    const showCopied = () => {
                        btn.innerHTML = '<iconify-icon icon="fluent:checkmark-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon> COPIED';
                        setTimeout(() => {
                            btn.innerHTML = '<iconify-icon icon="fluent:copy-16-regular" style="vertical-align: text-bottom; margin-right: 4px;"></iconify-icon> COPY ID';
                        }, 2000);
                    };

                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(idText).then(showCopied);
                    } else {
                        const temp = document.createElement('input');
                        temp.value = idText;
                        document.body.appendChild(temp);
                        temp.select();
                        document.execCommand('copy');
                        document.body.removeChild(temp);
                        showCopied();
                    }
                }
            </script>
        @else
            <!-- Tampilan Form Register -->
            <h1 class="page-title">Request Access</h1>
            <p class="subtitle">Daftar untuk mendapatkan Member ID otomatis ke katalog Vault.</p>

            @if($errors->any())
                <div class="vault-alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control vault-input" placeholder="Nama lengkap Anda" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control vault-input" placeholder="collector@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Access Key (Password)</label>
                    <input type="password" id="password" name="password" class="form-control vault-input" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm Access Key</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control vault-input" placeholder="Ulangi Access Key" required>
                </div>

                <button type="submit" class="btn-gold">GENERATE MEMBER ID</button>
            </form>

            <div class="footer-link">
                Sudah punya Member ID? <a href="{{ route('login') }}">Sign In</a>
            </div>
        @endif
    </div>
</body>
</html>