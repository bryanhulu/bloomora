@extends('layouts.public')

@section('title', 'Keranjang Belanja — Bloomora')

@section('content')
<main class="container shop-page">
    <div class="page-intro shop-page-intro text-center">
        <p class="eyebrow justify-content-center">Pilihan istimewa untukmu</p>
        <h1>Keranjang <em>belanja</em></h1>
    </div>

    @if (count($cartItems))
        <div class="row g-4">
            <div class="col-lg-8">
                <section class="shop-panel">
                    @foreach ($cartItems as $item)
                        <article class="cart-item">
                            <img src="{{ $item['product']->image_url ?: asset('images/flower-fallback.svg') }}" alt="{{ $item['product']->name }}" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'">
                            <div class="cart-item-info">
                                <h2>{{ $item['product']->name }}</h2>
                                <p>Rp {{ number_format($item['product']->price, 0, ',', '.') }} / bunga</p>
                                <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="cart-item-actions">
                                <form action="{{ route('cart.items.update', $item['product']) }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <label class="visually-hidden" for="quantity-{{ $item['product']->id }}">Jumlah {{ $item['product']->name }}</label>
                                    <input id="quantity-{{ $item['product']->id }}" class="form-control quantity-input" type="number" name="quantity" min="1" max="20" value="{{ $item['quantity'] }}" required>
                                    <button class="btn btn-outline-rose btn-sm" type="submit">Ubah</button>
                                </form>
                                <form action="{{ route('cart.items.destroy', $item['product']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link btn-sm text-danger px-0" type="submit">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </section>
                <a class="text-link d-inline-block mt-4" href="{{ route('catalog') }}">← Lanjut belanja</a>
            </div>
            <div class="col-lg-4">
                <aside class="shop-panel order-summary">
                    <p class="eyebrow">Ringkasan</p>
                    <h2>Total belanja</h2>
                    <div class="summary-row"><span>Subtotal produk</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                    <div class="summary-row"><span>Pengiriman</span><span>Dibicarakan setelah pesanan</span></div>
                    <a class="btn btn-rose w-100 mt-4" href="{{ route('checkout.create') }}">Lanjut ke checkout</a>
                    <small class="demo-note">Checkout ini hanya simulasi demo; tidak ada pembayaran sungguhan.</small>
                </aside>
            </div>
        </div>
    @else
        <section class="shop-panel cart-empty text-center">
            <span aria-hidden="true">♡</span>
            <h2>Keranjangmu masih kosong</h2>
            <p>Temukan rangkaian bunga yang ingin kamu kirimkan.</p>
            <a class="btn btn-rose mt-2" href="{{ route('catalog') }}">Jelajahi koleksi</a>
        </section>
    @endif
</main>
@endsection
