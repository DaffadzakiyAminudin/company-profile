<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - CVASS</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">CVASS Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}">Produk</a>
            <a href="{{ route('admin.categories.index') }}">Kategori</a>
            <a href="{{ route('admin.messages.index') }}">Pesan Masuk</a>
            <a href="{{ route('admin.profile.edit') }}">Profil Perusahaan</a>
            <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <p>Halo, {{ auth()->user()->name }}</p>
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
        </header>
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert danger">
                <strong>Periksa kembali input:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
