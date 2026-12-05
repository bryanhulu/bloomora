@extends('layouts.admin')

@section('title', 'Pesanan Website')
@section('heading', 'Pesanan website')

@section('content')
<section class="admin-panel">
    <div class="panel-heading">
        <div><p class="panel-eyebrow">Checkout katalog</p><h2>{{ $orders->total() }} pesanan</h2></div>
    </div>
    <p class="form-text">Pesanan website bersifat simulasi. Total baru dihitung sebagai pemasukan setelah status diubah menjadi selesai.</p>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Nomor pesanan</th><th>Pelanggan</th><th>Produk</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer_name }}<small class="d-block text-secondary">{{ $order->phone }}</small></td>
                    <td>{{ $order->items_count }} item</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td><span class="soft-tag">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></td>
                    <td class="fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada pesanan dari website.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</section>
@endsection
