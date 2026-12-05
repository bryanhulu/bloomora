@extends('layouts.public')

@section('title', 'Katalog Bunga — Bloomora')

@section('content')
<main>
    <section class="page-intro">
        <div class="container text-center">
            <p class="eyebrow justify-content-center"><span class="eyebrow-line"></span> Pilih yang paling mewakilimu<span class="eyebrow-line"></p>
            <h1>Koleksi <em>bunga</em></h1>
            <p>Setiap bunga punya cerita. Temukan rangkaian yang ingin kamu kirimkan.</p>
        </div>
    </section>
    <section class="container catalog-content">
        <form action="{{ route('catalog') }}" method="GET" class="catalog-filter mb-4">
            <label for="category" class="form-label">Kategori bunga</label>
            <select id="category" name="category" class="form-select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @if (request('category'))
                <a class="text-link small mt-2 d-inline-block" href="{{ route('catalog') }}">Hapus filter</a>
            @endif
        </form>
        <div class="row g-4">
            @forelse ($products as $product)
                @include('public.partials.product-card', ['product' => $product])
            @empty
                <div class="col-12"><div class="empty-state">Belum ada bunga untuk kategori ini.</div></div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-5">{{ $products->links() }}</div>
    </section>
</main>
@endsection
