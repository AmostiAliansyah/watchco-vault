<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Secured - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    
    <style>
        body {
            background-color: #030303;
            color: #ffffff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            background-image: radial-gradient(circle at center, #0a0a0a 0%, #030303 100%);
        }

        .success-container {
            max-width: 500px;
            width: 100%;
            padding: 40px;
            text-align: center;
            border: 1px solid #222;
            background-color: #050505;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        }

        .icon-wrap {
            color: #d4af37;
            font-size: 4rem;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease-out;
        }

        h1 {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            font-size: 2rem;
            letter-spacing: 2px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        p {
            font-size: 0.8rem;
            color: #888;
            letter-spacing: 1px;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .receipt-box {
            background-color: #0a0a0a;
            border: 1px solid #1a1a1a;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 40px;
            text-align: left;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            letter-spacing: 1px;
            margin-bottom: 15px;
            border-bottom: 1px solid #222;
            padding-bottom: 10px;
        }
        .receipt-row:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .receipt-label { color: #666; text-transform: uppercase; font-weight: bold; }
        .receipt-value { color: #ccc; font-family: monospace; font-size: 0.85rem; }
        .status-value { color: #d4af37; font-weight: bold; }

        .btn-return {
            display: block;
            background-color: transparent;
            color: #d4af37;
            border: 1px solid #d4af37;
            padding: 15px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-return:hover {
            background-color: #d4af37;
            color: #030303;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    @php $order = session('order'); @endphp

    <div class="success-container">
        <div class="icon-wrap">
            <iconify-icon icon="fluent:shield-checkmark-48-regular"></iconify-icon>
        </div>
        
        <h1>Transaction Secured</h1>
        <p>Your masterpiece is being prepared. Our armored logistics team will contact you shortly to coordinate the VIP delivery.</p>

        <div class="receipt-box">
            <div class="receipt-row">
                <span class="receipt-label">Invoice Code</span>
                <span class="receipt-value">{{ $order->invoice_code ?? 'INV-' . rand(10000, 99999) }}</span>
            </div>
            @if($order && $order->product)
            <div class="receipt-row">
                <span class="receipt-label">Timepiece</span>
                <span class="receipt-value">{{ $order->product->merk_jam }} {{ $order->product->tipe_jam }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Total Paid</span>
                <span class="receipt-value">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="receipt-row">
                <span class="receipt-label">Date</span>
                <span class="receipt-value">{{ date('d M Y') }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Vault Status</span>
                <span class="receipt-value status-value">{{ $order->status ?? 'ACQUIRED' }}</span>
            </div>
        </div>

        <a href="/home" class="btn-return">RETURN TO VAULT</a>
    </div>

</body>
</html>