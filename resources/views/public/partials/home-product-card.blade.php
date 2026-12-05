<div class="col">
    <article class="shop-product-card" data-product-card>
        <a class="shop-product-photo" href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image_url ?: asset('images/flower-fallback.svg') }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'">
        </a>
        <div class="shop-product-info">
            <a class="shop-product-name" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            <span class="shop-product-category">{{ $product->category->name }}</span>
            <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
            <form action="{{ route('cart.items.store', $product) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit">Tambah ke keranjang <span aria-hidden="true">+</span></button>
            </form>
        </div>
    </article>
</div>
