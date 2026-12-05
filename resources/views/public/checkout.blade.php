@extends('layouts.public')

@section('title', 'Checkout — Bloomora')

@section('content')
<main class="container shop-page">
    <div class="page-intro shop-page-intro text-center">
        <p class="eyebrow justify-content-center">Satu langkah lagi</p>
        <h1>Detail <em>pesanan</em></h1>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="shop-panel">
                <h2 class="shop-panel-title">Informasi penerima</h2>
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nama lengkap</label>
                        <input id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name') }}" maxlength="150" autocomplete="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor WhatsApp</label>
                        <input id="phone" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="mb-3">
                        <label for="delivery_address" class="form-label">Alamat pengiriman</label>
                        <textarea id="delivery_address" name="delivery_address" class="form-control" rows="3" maxlength="1500" autocomplete="street-address" required>{{ old('delivery_address') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan untuk toko <span class="text-muted">(opsional)</span></label>
                        <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                    </div>
                    <div class="detail-note mb-3"><span>✿</span> Mode demo: pesanan akan dicatat, tetapi pembayaran dan pengiriman tidak diproses.</div>
                    <button class="btn btn-rose w-100" type="submit">Buat pesanan · Rp {{ number_format($total, 0, ',', '.') }}</button>
                </form>
            </section>
        </div>
        <div class="col-lg-5">
            <aside class="shop-panel order-summary">
                <p class="eyebrow">Pesananmu</p>
                @foreach ($cartItems as $item)
                    <div class="summary-product">
                        <span>{{ $item['product']->name }} <small>× {{ $item['quantity'] }}</small></span>
                        <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="summary-row summary-total"><span>Total produk</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <a class="text-link d-inline-block mt-3" href="{{ route('cart.index') }}">← Kembali ke keranjang</a>
            </aside>
        </div>
    </div>
</main>
@endsection
