<!-- Grid Produk -->
<div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    @forelse($products as $product)
    <div class="col">
        <a href="/detail/{{ $product->id }}" style="text-decoration: none;">
            <div class="watch-card">
                <div class="image-wrapper">
                    @if($product->gambar)
                        <img src="{{ asset('images/' . $product->gambar) }}" alt="{{ $product->merk_jam }}">
                    @else
                        <div style="color: #d4af37; font-family: 'Times New Roman', serif; font-style: italic; font-size: 1.3rem; letter-spacing: 2px;">
                            {{ strtoupper($product->merk_jam) }}
                        </div>
                    @endif
                </div>
                <div class="card-details">
                    <div class="brand-text">{{ $product->merk_jam }}</div>
                    <div class="model-text">{{ $product->tipe_jam }}</div>
                    <div class="price-text">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-12 text-center" style="color: #777; padding: 50px 0;">
        Jam tangan tidak ditemukan untuk pencarian/filter yang dipilih.
    </div>
    @endforelse
</div>

<!-- Tombol Pagination -->
<div class="d-flex justify-content-center mb-5">
    {{ $products->links() }}
</div>
