<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        body { background-color: #030303; color: #fff; font-family: 'Helvetica Neue', Arial, sans-serif; }
        
        /* Navbar */
        .checkout-nav { padding: 20px 0; border-bottom: 1px solid #222; margin-bottom: 40px; }
        .back-link { color: #777; text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; transition: 0.3s; }
        .back-link:hover { color: #d4af37; }
        .logo-text { color: #d4af37; font-weight: bold; letter-spacing: 2px; font-size: 0.9rem; }
        .logo-text span { color: #ffffff; }
        
        /* Judul */
        h2 { font-family: 'Times New Roman', serif; font-style: italic; font-size: 2.2rem; letter-spacing: 1px; margin-bottom: 40px; font-weight: normal; }
        .section-title { font-size: 0.75rem; color: #777; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid #222; padding-bottom: 10px; margin-bottom: 30px; }
        
        /* Form Garis Bawah */
        .form-control-custom { background: transparent; border: none; border-bottom: 1px solid #333; color: #fff; border-radius: 0; padding: 10px 0; font-size: 0.85rem; margin-bottom: 30px; width: 100%; }
        .form-control-custom:focus { outline: none; border-bottom-color: #d4af37; box-shadow: none; }
        .form-control-custom::placeholder { color: #555; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }

        /* Payment Box */
        .payment-box { background-color: #121212; border: 1px solid #1a1a1a; border-radius: 4px; padding: 30px; text-align: center; cursor: pointer; transition: 0.3s; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .payment-box:hover, .payment-box.active { border-color: #d4af37; background-color: #1a1a1a; }
        .payment-box iconify-icon { font-size: 2rem; color: #888; margin-bottom: 15px; }
        .payment-box.active iconify-icon { color: #d4af37; }
        .payment-title { font-size: 0.7rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #ccc; }
        
        /* Order Summary Box */
        .summary-box { background-color: #121212; border-radius: 4px; padding: 40px; margin-bottom: 50px; }
        .summary-title { font-size: 0.8rem; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 30px; color: #fff; }
        
        .product-row { display: flex; align-items: center; margin-bottom: 30px; }
        .product-img { width: 90px; height: 110px; background-color: #1a1a1a; display: flex; align-items: center; justify-content: center; border-radius: 4px; margin-right: 20px; overflow: hidden; }
        .product-img img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .product-info .brand { color: #d4af37; font-size: 0.7rem; font-weight: bold; letter-spacing: 1px; margin-bottom: 5px; text-transform: uppercase; }
        .product-info .model { font-size: 1rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }

        .calc-row { display: flex; justify-content: space-between; font-size: 0.75rem; color: #888; margin-bottom: 15px; border-bottom: 1px solid #222; padding-bottom: 15px; }
        .calc-row:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .total-row { display: flex; justify-content: space-between; font-size: 0.95rem; font-weight: bold; color: #d4af37; border-top: 1px solid #333; padding-top: 20px; margin-top: 20px; }
        
        /* Tombol Confirm */
        .btn-confirm { background-color: #e0e0e0; color: #000; width: 100%; padding: 15px; font-weight: 800; letter-spacing: 1px; font-size: 0.85rem; border-radius: 4px; border: none; margin-top: 40px; transition: 0.3s; text-transform: uppercase; cursor: pointer; }
        .btn-confirm:hover { background-color: #d4af37; color: #fff; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 900px;">
        <!-- Navbar -->
        <div class="d-flex justify-content-between align-items-center checkout-nav">
            <a href="/detail/{{ $product->id }}" class="back-link">+ BACK TO VAULT</a>
            <div class="logo-text">WATCHCO<span>VAULT</span></div>
        </div>

        <h2>Secure Checkout</h2>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('checkout.process', $product->id) }}" method="POST">
            @csrf
            <div class="row">
                <!-- Bagian Kiri: Shipping & Payment -->
                <div class="col-md-7 pe-md-5">
                    <div class="section-title mt-2">SHIPPING INFORMATION</div>
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-control-custom" placeholder="FIRST NAME" value="{{ auth()->user()->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control-custom" placeholder="MEMBER ID" value="{{ auth()->user()->member_id }}" readonly>
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control-custom" placeholder="DELIVERY ADDRESS" required>
                        </div>
                    </div>

                    <div class="section-title mt-5">PAYMENT METHOD</div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="payment-box active" onclick="selectPayment(this)">
                                <iconify-icon icon="fluent:wallet-16-regular"></iconify-icon>
                                <div class="payment-title">BANK WIRE</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="payment-box" onclick="selectPayment(this)">
                                <iconify-icon icon="fluent:payment-16-regular"></iconify-icon>
                                <div class="payment-title">BLACK CARD</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian Kanan: Order Summary -->
                <div class="col-md-5 mt-5 mt-md-0">
                    <div class="summary-box">
                        <div class="summary-title">ORDER SUMMARY</div>
                        
                        <div class="product-row">
                            <div class="product-img">
                                @if($product->gambar)
                                    <img src="{{ asset('images/' . $product->gambar) }}" alt="{{ $product->merk_jam }}">
                                @else
                                    <div style="color: #d4af37; font-family: 'Times New Roman', serif; font-style: italic; font-size: 0.8rem;">
                                        {{ strtoupper($product->merk_jam) }}
                                    </div>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="brand">{{ $product->merk_jam }}</div>
                                <div class="model">{{ $product->tipe_jam }}</div>
                            </div>
                        </div>

                        <div style="border-bottom: 1px solid #222; margin-bottom: 25px;"></div>

                        <div class="calc-row">
                            <span>Subtotal</span>
                            <span>Rp. {{ number_format($product->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="calc-row">
                            <span>VIP Courier & Insurance</span>
                            <span>Included</span>
                        </div>

                        <div class="total-row">
                            <span>Total Due</span>
                            <span>Rp. {{ number_format($product->harga, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="btn-confirm">CONFIRM TRANSACTION</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function selectPayment(element) {
            document.querySelectorAll('.payment-box').forEach(box => box.classList.remove('active'));
            element.classList.add('active');
        }
    </script>
</body>
</html>