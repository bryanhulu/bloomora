@extends('layouts.admin')

@section('title', 'Detail Pesanan Website')
@section('heading', 'Detail pesanan')

@section('content')
<section class="admin-panel">
    <div class="panel-heading">
        <div><p class="panel-eyebrow">Nomor pesanan</p><h2>{{ $order->order_number }}</h2></div>
        <a href="{{ route('admin.orders.index') }}" class="text-link">← Semua pesanan</a>
    </div>
    <div class="row g-4">
        <div class="col-lg-7">
            <h3 class="admin-subheading">Produk dipesan</h3>
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td><div class="product-table-cell">@if ($item->image_url)<img src="{{ $item->image_url }}" alt="">@endif<strong>{{ $item->product_name }}</strong></div></td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="order-admin-total">Total pesanan <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
        </div>
        <div class="col-lg-5">
            <h3 class="admin-subheading">Informasi penerima</h3>
            <dl class="transaction-details order-customer-details">
                <div><dt>Nama</dt><dd>{{ $order->customer_name }}</dd></div>
                <div><dt>WhatsApp</dt><dd>{{ $order->phone }}</dd></div>
                <div><dt>Alamat pengiriman</dt><dd>{{ $order->delivery_address }}</dd></div>
                @if ($order->notes)<div><dt>Catatan</dt><dd>{{ $order->notes }}</dd></div>@endif
                <div><dt>Dibuat</dt><dd>{{ $order->created_at->format('d M Y, H:i') }}</dd></div>
            </dl>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mt-4">
                @csrf
                @method('PATCH')
                <label for="status" class="form-label">Status pesanan</label>
                <div class="d-flex gap-2">
                    <select id="status" name="status" class="form-select" required>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-rose" type="submit">Simpan</button>
                </div>
            </form>
            <p class="form-text mt-2">Hanya pesanan berstatus selesai yang masuk ke total pemasukan.</p>
        </div>
    </div>
</section>
@endsection
