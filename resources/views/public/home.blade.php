@extends('layouts.public')

@section('title', 'Bloomora — Bunga untuk setiap cerita')

@section('content')
<main class="home-storefront">
    <section class="shop-hero">
        <div class="container-fluid px-4 px-xl-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-4 shop-hero-copy" data-hero-copy>
                    <p class="shop-kicker">FLOWERS</p>
                    <h1>Blossoms for Every Occasion</h1>
                    <p>Elevate your moments with our artfully-crafted flower arrangements.</p>
                    <a href="#selections" class="shop-hero-link">Temukan rangkaianmu <span aria-hidden="true">↓</span></a>
                </div>
                <div class="col-lg-8 shop-hero-visual" data-hero-image>
                    <img src="https://images.unsplash.com/photo-1494972308805-463bc619d34e?auto=format&amp;fit=crop&amp;w=1800&amp;q=90" alt="Rangkaian mawar merah Bloomora" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'">
                </div>
            </div>
        </div>
    </section>

    <section class="shop-selections container-fluid px-4 px-xl-5" id="selections">
        <h2 class="shop-section-label">OUR SELECTIONS</h2>
        <div class="category-rail">
            @forelse ($categories as $category)
                @php($categoryImage = optional($category->products->first())->image_url ?: asset('images/flower-fallback.svg'))
                <a class="category-tile" href="{{ route('home', ['category' => $category->id]) }}">
                    <span class="category-image"><img src="{{ $categoryImage }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/flower-fallback.svg') }}'"></span>
                    <span>{{ $category->name }}</span>
                </a>
            @empty
                <p class="shop-muted">Koleksi bunga sedang disiapkan.</p>
            @endforelse
        </div>
    </section>

    <section class="shop-products container-fluid px-4 px-xl-5" aria-labelledby="product-heading">
        <form class="shop-filter-bar" action="{{ route('home') }}" method="GET">
            <label class="shop-filter">
                <span>Sort</span>
                <select name="sort" onchange="this.form.submit()" aria-label="Urutkan produk">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                </select>
            </label>
            <label class="shop-filter">
                <span>Category</span>
                <select name="category" onchange="this.form.submit()" aria-label="Pilih kategori">
                    <option value="">Semua bunga</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            @if (request()->filled('category'))
                <a class="shop-clear-filter" href="{{ route('home', request()->only('sort')) }}">Hapus filter <span aria-hidden="true">×</span></a>
            @endif
            <span class="shop-product-count">{{ $products->total() }} bunga</span>
        </form>

        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 g-lg-4 shop-product-grid">
            @forelse ($products as $product)
                @include('public.partials.home-product-card', ['product' => $product])
            @empty
                <div class="col-12"><div class="empty-state">Belum ada bunga untuk pilihan ini.</div></div>
            @endforelse
        </div>
        @if ($products->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $products->links() }}</div>
        @endif
    </section>

    <section class="shop-about" id="about">
        <div class="container text-center">
            <p class="shop-kicker">MADE WITH CARE</p>
            <h2>Small details, <em>beautiful moments.</em></h2>
            <p>Bunga segar yang dipilih dan dirangkai dengan penuh perhatian, untuk menemani momen spesialmu.</p>
        </div>
    </section>
</main>
@endsection
