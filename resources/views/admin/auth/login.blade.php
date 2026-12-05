<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Bloomora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand-mark" href="{{ route('home') }}">bloomora<span>.</span></a>
        <p class="eyebrow mt-4">Ruang pengelola</p>
        <h1>Selamat datang<br>kembali.</h1>
        <p class="text-secondary mb-4">Masuk untuk mengelola toko Bloomora.</p>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" autocomplete="username" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button class="btn btn-rose w-100 mt-2" type="submit">Masuk ke dashboard <span aria-hidden="true">↗</span></button>
        </form>
        <a class="text-link d-block text-center mt-4" href="{{ route('home') }}">← Kembali ke website</a>
    </main>
</body>
</html>
