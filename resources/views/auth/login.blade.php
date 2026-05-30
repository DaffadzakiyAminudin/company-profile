<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - CVASS</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-body">
    <form class="login-card" method="POST" action="{{ route('login.submit') }}">
        @csrf
        <h1>Login Admin</h1>
        <p>Kelola produk, profil perusahaan, dan pesan masuk.</p>
        @if($errors->any())<div class="alert danger">{{ $errors->first() }}</div>@endif
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="btn primary" type="submit">Masuk</button>
        <a href="{{ route('home') }}">Kembali ke website</a>
        <small>Default: admin@cvass.test / password123</small>
    </form>
</body>
</html>
