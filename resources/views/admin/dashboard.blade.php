@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Ringkasan toko')

@section('content')
<div class="stat-grid">
    <article class="stat-card stat-pink"><span class="stat-icon">↗</span><p>Total pemasukan</p><strong>Rp {{ number_format($income, 0, ',', '.') }}</strong><small>Transaksi + pesanan selesai</small></article>
    <article class="stat-card"><span class="stat-icon">▤</span><p>Total transaksi</p><strong>{{ number_format($transactionCount) }}</strong><small>Transaksi + pesanan website</small></article>
    <article class="stat-card"><span class="stat-icon">✿</span><p>Total produk</p><strong>{{ number_format($productCount) }}</strong><small>Koleksi aktif di katalog</small></article>
    <article class="stat-card"><span class="stat-icon">−</span><p>Total pengeluaran</p><strong>Rp {{ number_format($expenses, 0, ',', '.') }}</strong><small>Saldo bersih Rp {{ number_format($balance, 0, ',', '.') }}</small></article>
</div>
<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <section class="admin-panel chart-panel">
            <div class="panel-heading"><div><p class="panel-eyebrow">Keuangan {{ now()->year }}</p><h2>Pemasukan &amp; pengeluaran</h2></div><span class="panel-pill">12 bulan</span></div>
            <div class="chart-wrap"><canvas id="financeChart" aria-label="Grafik pemasukan dan pengeluaran per bulan"></canvas></div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-panel balance-panel">
            <p class="panel-eyebrow">Posisi keuangan</p><h2>Saldo bersih</h2>
            <strong class="balance-amount">Rp {{ number_format($balance, 0, ',', '.') }}</strong>
            <div class="balance-row"><span>Pemasukan</span><strong>Rp {{ number_format($income, 0, ',', '.') }}</strong></div>
            <div class="balance-row"><span>Pengeluaran</span><strong>Rp {{ number_format($expenses, 0, ',', '.') }}</strong></div>
            <a href="{{ route('admin.expenses.index') }}" class="text-link mt-3 d-inline-block">Kelola pengeluaran ↗</a>
        </section>
    </div>
</div>
<section class="admin-panel mt-4">
    <div class="panel-heading"><div><p class="panel-eyebrow">Aktivitas terbaru</p><h2>Transaksi terakhir</h2></div><a class="text-link" href="{{ route('admin.transactions.index') }}">Semua transaksi ↗</a></div>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Pelanggan</th><th>Produk</th><th>Tanggal</th><th>Total</th></tr></thead>
            <tbody>
            @forelse ($recentTransactions as $transaction)
                <tr><td>{{ $transaction->customer_name }}</td><td>{{ $transaction->product->name }}</td><td>{{ $transaction->transaction_date->format('d M Y') }}</td><td class="fw-semibold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada transaksi yang dicatat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="admin-panel mt-4">
    <div class="panel-heading"><div><p class="panel-eyebrow">Pembelian dari katalog</p><h2>Pesanan website terbaru</h2></div><a class="text-link" href="{{ route('admin.orders.index') }}">Semua pesanan ↗</a></div>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Nomor pesanan</th><th>Pelanggan</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($recentOrders as $order)
                <tr><td>{{ $order->order_number }}</td><td>{{ $order->customer_name }}</td><td><span class="soft-tag">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></td><td class="fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.show', $order) }}">Detail</a></td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pesanan dari website.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('financeChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                { label: 'Pemasukan', data: @json($incomeByMonth), backgroundColor: '#c98292', borderRadius: 6 },
                { label: 'Pengeluaran', data: @json($expensesByMonth), backgroundColor: '#ded1c2', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
            scales: { y: { beginAtZero: true, ticks: { callback: value => 'Rp ' + Number(value).toLocaleString('id-ID') }, grid: { color: '#f0ece8' } }, x: { grid: { display: false } } }
        }
    });
</script>
@endpush
