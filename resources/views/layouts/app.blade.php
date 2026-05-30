<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $profile?->meta_title ?? 'CV Anugerah Sukses Sejahtera')</title>
    <meta name="description" content="@yield('description', $profile?->meta_description ?? 'Website resmi CV Anugerah Sukses Sejahtera.')">
    <meta name="theme-color" content="#0f3d5e">
    <link rel="icon" href="{{ asset('images/products/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten utama</a>
<header class="site-header" id="beranda">
    <nav class="navbar" aria-label="Navigasi utama">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $profile?->name ?? 'CV Anugerah Sukses Sejahtera' }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo CV Anugerah Sukses Sejahtera" class="brand-logo">
            <span><strong>{{ $profile?->name ?? 'CV Anugerah' }}</strong><small>{{ $profile?->brand_name ?? 'Sukses Sejahtera' }}</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav-menu">Menu</button>
        <div class="nav-menu" id="nav-menu">
            <a href="{{ route('home') }}#profil">Profil</a>
            <a href="{{ route('home') }}#layanan">Layanan</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('home') }}#proses">Proses</a>
            <a href="{{ route('home') }}#kontak" class="nav-cta">Hubungi Kami</a>
            <a href="{{ route('login') }}" class="admin-link">Admin</a>
        </div>
    </nav>
    @yield('hero')
</header>

<main id="main">
    @if(session('success'))
        <div class="container alert success">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong>{{ $profile?->name ?? 'CV Anugerah Sukses Sejahtera' }}</strong>
            <p>{{ $profile?->subtitle ?? 'Bengkel Seal & Sparepart Karet Teknik' }}</p>
        </div>
        <div>
            <span>Alamat</span>
            <p>{{ $profile?->address ?? 'Ketintang Barat 3 No. 182, Surabaya' }}</p>
        </div>
        <div>
            <span>Kontak</span>
            <p>Telp: {{ $profile?->phone ?? '08xx-xxxx-xxxx' }}<br>Email: {{ $profile?->email ?? 'info@domain-anda.com' }}</p>
        </div>
    </div>
    <p class="copyright">© {{ date('Y') }} {{ $profile?->name ?? 'CV Anugerah Sukses Sejahtera' }}. All rights reserved.</p>
</footer>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
