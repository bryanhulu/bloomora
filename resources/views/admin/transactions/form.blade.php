@extends('layouts.admin')

@section('title', 'Catat Transaksi')
@section('heading', 'Catat transaksi')

@section('content')
<section class="admin-panel form-panel">
    <div class="panel-heading"><div><p class="panel-eyebrow">Pemasukan toko</p><h2>Detail penjualan</h2></div><a href="{{ route('admin.transactions.index') }}" class="text-link">← Kembali</a></div>
    <form action="{{ route('admin.transactions.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label for="customer_name" class="form-label">Nama pelanggan</label><input id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name') }}" maxlength="150" required></div>
            <div class="col-md-6"><label for="product_id" class="form-label">Produk</label><select id="product_id" name="product_id" class="form-select" required><option value="">Pilih produk</option>@foreach ($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price }}" @selected(old('product_id') == $product->id)>{{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}</option>@endforeach</select></div>
            <div class="col-md-4"><label for="quantity" class="form-label">Jumlah</label><input id="quantity" type="number" name="quantity" class="form-control" min="1" max="1000" value="{{ old('quantity', 1) }}" required></div>
            <div class="col-md-4"><label for="transaction_date" class="form-label">Tanggal transaksi</label><input id="transaction_date" type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', now()->toDateString()) }}" required></div>
            <div class="col-md-4"><label class="form-label">Perkiraan total</label><div class="form-control bg-light" id="totalPreview">Rp 0</div></div>
        </div>
        <p class="form-text mt-3">Total dihitung otomatis dari harga produk dan jumlah yang dibeli.</p>
        <button class="btn btn-rose mt-2" type="submit">Simpan transaksi</button>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    function updateTotal() {
        const price = Number(productSelect.selectedOptions[0]?.dataset.price || 0);
        const quantity = Number(quantityInput.value || 0);
        document.getElementById('totalPreview').textContent = 'Rp ' + (price * quantity).toLocaleString('id-ID');
    }
    productSelect.addEventListener('change', updateTotal);
    quantityInput.addEventListener('input', updateTotal);
    updateTotal();
</script>
@endpush
