<div class="col-sm-6 col-lg-3">
    <article class="product-card" data-product-card>
        <a class="product-image" href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image_url ?: asset('images/flower-fallback.svg') }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'">
            <span class="product-badge">{{ $product->category->name }}</span>
        </a>
        <div class="product-info">
            <div class="d-flex justify-content-between gap-2 align-items-start">
                <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                <span class="product-heart" aria-hidden="true">♡</span>
            </div>
            <p>{{ \Illuminate\Support\Str::limit($product->description, 58) }}</p>
            <div class="d-flex justify-content-between align-items-center">
                <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                <a class="product-arrow" href="{{ route('products.show', $product) }}" aria-label="Lihat {{ $product->name }}">↗</a>
            </div>
            <form action="{{ route('cart.items.store', $product) }}" method="POST" class="mt-3">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button class="btn btn-rose btn-sm w-100" type="submit">Tambah ke keranjang</button>
            </form>
        </div>
    </article>
</div>
