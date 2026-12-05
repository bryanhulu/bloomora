<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Bloomora Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-site">
    <aside class="admin-sidebar">
        <a class="brand-mark" href="{{ route('admin.dashboard') }}">bloomora<span>.</span></a>
        <p class="sidebar-label">MENU UTAMA</p>
        <nav class="admin-nav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>◫</span> Ringkasan</a>
            <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><span>✿</span> Produk</a>
            <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><span>♡</span> Pesanan website</a>
            <a class="{{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}"><span>↗</span> Transaksi</a>
            <a class="{{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}" href="{{ route('admin.expenses.index') }}"><span>−</span> Pengeluaran</a>
        </nav>
        <div class="sidebar-bottom">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"><span>↗</span> Lihat website</a>
            <div class="admin-user"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div></div>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="logout-button" type="submit">Keluar <span>→</span></button></form>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div><span class="admin-topbar-kicker">Bloomora / Admin</span><h1>@yield('heading', 'Ringkasan')</h1></div>
            <div class="admin-date">{{ now()->translatedFormat('l, d F Y') }}</div>
        </header>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
