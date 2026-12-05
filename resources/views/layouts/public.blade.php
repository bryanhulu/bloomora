<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bloomora — Bunga untuk setiap cerita')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-site">
    <nav class="navbar navbar-expand-lg bloom-navbar sticky-top">
        <div class="container-fluid px-4 px-xl-5">
            <a class="navbar-brand brand-mark nav-wordmark" href="{{ route('home') }}">BLOOMORA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mx-auto gap-lg-4">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#selections">Collections</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
                </ul>
                <div class="nav-tools">
                    <a href="{{ route('home') }}#selections" aria-label="Cari koleksi">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"></circle><path d="m16 16 4 4"></path></svg>
                    </a>
                    <a href="{{ route('login') }}" aria-label="Login admin">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.3"></circle><path d="M5.5 20c.4-3.5 2.8-5.3 6.5-5.3s6.1 1.8 6.5 5.3"></path></svg>
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-bag" aria-label="Keranjang, {{ array_sum(array_map('intval', session('cart', []))) }} produk">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l1 12H4L5 8Z"></path><path d="M9 8V6a3 3 0 0 1 6 0v2"></path></svg>
                        <span>{{ array_sum(array_map('intval', session('cart', []))) }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container pt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>
    @endif
    @if (session('error'))
        <div class="container pt-3"><div class="alert alert-danger mb-0">{{ session('error') }}</div></div>
    @endif
    @if ($errors->any())
        <div class="container pt-3"><div class="alert alert-danger mb-0"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
    @endif
    @yield('content')

    <footer class="site-footer" id="contact">
        <div class="container py-5">
            <div class="row gy-4 align-items-start">
                <div class="col-lg-5">
                    <a class="brand-mark footer-brand" href="{{ route('home') }}">bloomora<span>.</span></a>
                    <p class="mt-3 mb-0 footer-muted">Merangkai bunga dengan hati, untuk cerita yang ingin kamu kenang.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer-heading">Jelajahi</h2>
                    <a href="{{ route('catalog') }}">Koleksi bunga</a>
                    <a href="{{ route('home') }}#about">Tentang kami</a>
                </div>
                <div class="col-6 col-lg-4">
                    <h2 class="footer-heading">Hubungi kami</h2>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', (string) config('services.bloomora.whatsapp')) }}">WhatsApp: {{ config('services.bloomora.whatsapp') }}</a>
                    <a href="mailto:hello@bloomora.test">hello@bloomora.test</a>
                </div>
            </div>
            <div class="footer-bottom mt-5 pt-4">© {{ date('Y') }} Bloomora. Dibuat dengan penuh kasih.</div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
