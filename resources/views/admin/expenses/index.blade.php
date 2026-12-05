@extends('layouts.admin')

@section('title', 'Pengeluaran')
@section('heading', 'Catatan pengeluaran')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <section class="admin-panel">
            <div class="panel-heading"><div><p class="panel-eyebrow">Arus keluar toko</p><h2>{{ $expenses->total() }} catatan</h2></div></div>
            <div class="table-responsive"><table class="table admin-table align-middle mb-0">
                <thead><tr><th>Keterangan</th><th>Tanggal</th><th>Jumlah</th><th></th></tr></thead>
                <tbody>
                @forelse ($expenses as $expense)
                    <tr><td>{{ $expense->description }}</td><td>{{ $expense->expense_date->format('d M Y') }}</td><td class="fw-semibold">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td><td><form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada pengeluaran yang dicatat.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-4">{{ $expenses->links() }}</div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-panel">
            <div class="panel-heading"><div><p class="panel-eyebrow">Arus keluar toko</p><h2>Tambah pengeluaran</h2></div></div>
            <form action="{{ route('admin.expenses.store') }}" method="POST">
                @csrf
                <div class="mb-3"><label for="description" class="form-label">Keterangan</label><input id="description" name="description" class="form-control" value="{{ old('description') }}" maxlength="200" placeholder="Contoh: Pembelian pita" required></div>
                <div class="mb-3"><label for="amount" class="form-label">Jumlah (Rp)</label><input id="amount" type="number" name="amount" class="form-control" value="{{ old('amount') }}" min="1" step="1000" required></div>
                <div class="mb-3"><label for="expense_date" class="form-label">Tanggal</label><input id="expense_date" type="date" name="expense_date" class="form-control" value="{{ old('expense_date', now()->toDateString()) }}" required></div>
                <button class="btn btn-rose w-100" type="submit">Simpan pengeluaran</button>
            </form>
        </section>
    </div>
</div>
@endsection
