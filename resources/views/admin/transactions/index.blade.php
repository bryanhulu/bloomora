@extends('layouts.admin')

@section('title', 'Transaksi')
@section('heading', 'Transaksi penjualan')

@section('content')
<section class="admin-panel">
    <div class="panel-heading"><div><p class="panel-eyebrow">Pemasukan toko</p><h2>{{ $transactions->total() }} transaksi</h2></div><a href="{{ route('admin.transactions.create') }}" class="btn btn-rose">+ Catat transaksi</a></div>
    <div class="table-responsive"><table class="table admin-table align-middle mb-0">
        <thead><tr><th>Pelanggan</th><th>Produk</th><th>Jumlah</th><th>Tanggal</th><th>Total</th><th></th></tr></thead>
        <tbody>
        @forelse ($transactions as $transaction)
            <tr><td>{{ $transaction->customer_name }}</td><td>{{ $transaction->product->name }}</td><td>{{ $transaction->quantity }}</td><td>{{ $transaction->transaction_date->format('d M Y') }}</td><td class="fw-semibold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td><td><div class="table-actions"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.transactions.show', $transaction) }}">Detail</a><form action="{{ route('admin.transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></div></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi penjualan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="mt-4">{{ $transactions->links() }}</div>
</section>
@endsection
