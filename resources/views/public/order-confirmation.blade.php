@extends('layouts.public')

@section('title', 'Pesanan Dibuat — Bloomora')

@section('content')
<main class="container shop-page">
    <section class="shop-panel confirmation-panel">
        <p class="eyebrow justify-content-center">Terima kasih sudah memilih Bloomora</p>
        <h1>Pesananmu <em>tercatat.</em></h1>
        <p class="body-copy">Ini pesanan demo. Tidak ada pembayaran atau pengiriman sungguhan yang diproses.</p>
        <div class="order-number">Nomor pesanan <strong>{{ $order->order_number }}</strong></div>

        <div class="row g-4 text-start mt-2">
            <div class="col-md-6">
                <h2 class="shop-panel-title">Penerima</h2>
                <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                <p class="mb-1">{{ $order->phone }}</p>
                <p class="mb-0">{{ $order->delivery_address }}</p>
                @if ($order->notes)<p class="mt-2 mb-0"><span class="text-muted">Catatan:</span> {{ $order->notes }}</p>@endif
            </div>
            <div class="col-md-6">
                <h2 class="shop-panel-title">Rincian produk</h2>
                @foreach ($order->items as $item)
                    <div class="summary-product">
                        <span>{{ $item->product_name }} <small>× {{ $item->quantity }}</small></span>
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="summary-row summary-total"><span>Total</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
            </div>
        </div>
        <a class="btn btn-rose mt-4" href="{{ route('catalog') }}">Kembali ke katalog</a>
    </section>
</main>
@endsection
