@extends('layouts.admin')

@section('title', 'Produk')
@section('heading', 'Produk bunga')

@section('content')
<section class="admin-panel">
    <div class="panel-heading"><div><p class="panel-eyebrow">Katalog Bloomora</p><h2>{{ $products->total() }} produk</h2></div><a href="{{ route('admin.products.create') }}" class="btn btn-rose">+ Tambah produk</a></div>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><div class="product-table-cell"><img src="{{ $product->image_url ?: asset('images/flower-fallback.svg') }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'"><div><strong>{{ $product->name }}</strong><small>{{ \Illuminate\Support\Str::limit($product->description, 48) }}</small></div></div></td>
                    <td><span class="soft-tag">{{ $product->category->name }}</span></td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td><div class="table-actions"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a><form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada produk bunga.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
