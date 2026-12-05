@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('heading', 'Detail transaksi')

@section('content')
<section class="admin-panel transaction-detail-panel">
    <div class="panel-heading"><div><p class="panel-eyebrow">Nomor transaksi #{{ $transaction->id }}</p><h2>Ringkasan penjualan</h2></div><a href="{{ route('admin.transactions.index') }}" class="text-link">← Semua transaksi</a></div>
    <dl class="transaction-details">
        <div><dt>Nama pelanggan</dt><dd>{{ $transaction->customer_name }}</dd></div>
        <div><dt>Produk</dt><dd>{{ $transaction->product->name }}</dd></div>
        <div><dt>Kategori</dt><dd>{{ $transaction->product->category->name }}</dd></div>
        <div><dt>Harga satuan</dt><dd>Rp {{ number_format($transaction->product->price, 0, ',', '.') }}</dd></div>
        <div><dt>Jumlah</dt><dd>{{ $transaction->quantity }} bunga</dd></div>
        <div><dt>Tanggal transaksi</dt><dd>{{ $transaction->transaction_date->format('d F Y') }}</dd></div>
        <div class="total-detail"><dt>Total harga</dt><dd>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</dd></div>
    </dl>
</section>
@endsection
