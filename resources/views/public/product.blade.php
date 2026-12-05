@extends('layouts.public')

@section('title', $product->name.' — Bloomora')

@section('content')
<main class="container product-detail">
    <nav class="breadcrumb-line"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('catalog') }}">Catalog</a><span>/</span><span>{{ $product->name }}</span></nav>
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="detail-image">
                <img src="{{ $product->image_url ?: asset('images/flower-fallback.svg') }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'">
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <p class="eyebrow">{{ $product->category->name }}</p>
            <h1 class="detail-title">{{ $product->name }}</h1>
            <p class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="body-copy">{{ $product->description }}</p>
            <div class="detail-note"><span>✿</span> Dirangkai segar setelah pesanan dikonfirmasi.</div>
            <form action="{{ route('cart.items.store', $product) }}" method="POST" class="mt-4">
                @csrf
                <label for="quantity" class="form-label">Jumlah</label>
                <div class="d-flex gap-2">
                    <input id="quantity" class="form-control" type="number" name="quantity" min="1" max="20" value="{{ old('quantity', 1) }}" required>
                    <button class="btn btn-rose flex-grow-1" type="submit">Tambah ke keranjang</button>
                </div>
            </form>
            <a class="btn btn-rose btn-lg w-100 mt-4" target="_blank" rel="noopener" href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Halo Bloomora, saya tertarik memesan '.$product->name.'. Apakah masih tersedia?') }}">Pesan melalui WhatsApp <span aria-hidden="true">↗</span></a>
            <a class="text-link d-inline-block mt-4" href="{{ route('catalog') }}">← Kembali ke koleksi</a>
        </div>
    </div>
</main>
@endsection
