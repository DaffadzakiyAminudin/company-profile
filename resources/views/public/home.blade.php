@extends('layouts.app')

@section('title', $profile?->meta_title ?? 'CV Anugerah Sukses Sejahtera | Bengkel Seal Surabaya')
@section('description', $profile?->meta_description ?? 'Produksi dan modifikasi sparepart karet teknik di Surabaya.')

@section('hero')
<section class="hero container">
    <div class="hero-copy">
        <p class="eyebrow">{{ $profile?->subtitle ?? 'Bengkel Seal & Sparepart Karet Teknik' }}</p>
        <h1>Solusi custom seal, rubber part, dan machining untuk kebutuhan industri.</h1>
        <p class="lead">Kami membantu kebutuhan produksi, perawatan, dan perbaikan mesin melalui pembuatan serta modifikasi sparepart karet teknik, hydraulic & pneumatic seal, mechanical seal, dan komponen presisi.</p>
        <div class="hero-actions">
            <a class="btn primary" href="{{ route('products.index') }}">Lihat Produk</a>
            <a class="btn secondary" href="#kontak">Minta Penawaran</a>
        </div>
        <div class="trust-list" aria-label="Keunggulan singkat">
            <span>Berdiri sejak {{ $profile?->founded_year ?? 2007 }}</span>
            <span>Custom by sample/drawing</span>
            <span>Untuk pabrik & kapal</span>
        </div>
    </div>
    <div class="hero-card" aria-label="Ringkasan layanan">
        <img src="{{ asset('images/products/hero-machine.svg') }}" alt="Ilustrasi bengkel seal dan machining" loading="eager">
        <div class="hero-card-info">
            <strong>Produksi & Modifikasi</strong>
            <p>O-Ring, Mechanical Seal, Oil Seal, Packing Seal, Butterfly Valve, Piston Seal, Membrane, Hydraulic Seal, Pneumatic Seal, Seal Food Grade, dan Sealing Carbon.</p>
        </div>
    </div>
</section>
@endsection

@section('content')
<section class="section container stats" aria-label="Statistik perusahaan">
    <div><strong>17+</strong><span>Tahun pengalaman</span></div>
    <div><strong>{{ $featuredProducts->count() }}+</strong><span>Produk unggulan</span></div>
    <div><strong>Custom</strong><span>Material, ukuran & profil</span></div>
    <div><strong>{{ $profile?->city ?? 'Surabaya' }}</strong><span>{{ $profile?->address ?? 'Ketintang Barat 3 No. 182' }}</span></div>
</section>

<section class="section container two-column" id="profil">
    <div>
        <p class="eyebrow">Profil Perusahaan</p>
        <h2>Partner pembuatan sparepart industri yang sulit ditemukan di pasaran.</h2>
    </div>
    <div class="content-block">
        <p>{{ $profile?->description }}</p>
        <p>Kami melayani kebutuhan sistem hydraulic & pneumatic seperti piston seal, rod seal, guide ring, back-up ring, dust seal, o-ring, rotary seal, serta berbagai bentuk seal lainnya. Selain part karet, kami dapat membantu pengerjaan berbahan dasar besi, baja, tungsten carbide, dan komponen mekanik lainnya.</p>
    </div>
</section>

<section class="section service-wrap" id="layanan">
    <div class="container section-heading">
        <p class="eyebrow">Layanan Utama</p>
        <h2>Dari sampel rusak hingga part siap pakai.</h2>
        <p>Kami menyesuaikan proses pengerjaan dengan fungsi, spesifikasi, material, dan kondisi kerja komponen.</p>
    </div>
    <div class="container service-grid">
        <article><span>01</span><h3>Produksi Seal Custom</h3><p>Pembuatan o-ring, gasket, hydraulic seal, pneumatic seal, rotary seal, seal valve, dan produk seal lain sesuai kebutuhan aplikasi.</p></article>
        <article><span>02</span><h3>Modifikasi Sparepart</h3><p>Part yang sulit dicari dapat dibuat ulang atau dimodifikasi berdasarkan sampel, drawing, ukuran, dan kondisi penggunaan.</p></article>
        <article><span>03</span><h3>Machining & CNC</h3><p>Pengerjaan komponen presisi menggunakan mesin bubut/CNC untuk kebutuhan repair, prototyping, dan produksi part mekanik.</p></article>
        <article><span>04</span><h3>Konsultasi Material</h3><p>Pemilihan material menyesuaikan media kerja, tekanan, temperatur, gesekan, dan ketahanan kimia yang dibutuhkan.</p></article>
    </div>
</section>

<section class="section container" id="produk">
    <div class="section-heading split">
        <div><p class="eyebrow">Katalog Produk</p><h2>Produk unggulan</h2></div>
        <a href="{{ route('products.index') }}" class="text-link">Lihat semua produk</a>
    </div>
    <div class="product-grid">
        @forelse($featuredProducts as $product)
            <article class="product-card">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                <div class="product-body">
                    <span>{{ $product->tag }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->short_description }}</p>
                    <ul>
                        @foreach(($product->specs ?? []) as $spec)
                            <li>{{ $spec }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('products.show', $product) }}" class="text-link">Detail produk</a>
                </div>
            </article>
        @empty
            <p>Belum ada produk aktif.</p>
        @endforelse
    </div>
</section>

<section class="section process" id="proses">
    <div class="container section-heading"><p class="eyebrow">Alur Pemesanan</p><h2>Proses kerja sederhana dan terukur.</h2></div>
    <div class="container process-grid">
        <div><strong>1</strong><h3>Kirim kebutuhan</h3><p>Kirim foto, sampel, ukuran, drawing, atau deskripsi kebutuhan part.</p></div>
        <div><strong>2</strong><h3>Analisis teknis</h3><p>Kami bantu cek material, ukuran, fungsi, media kerja, dan metode produksi.</p></div>
        <div><strong>3</strong><h3>Penawaran</h3><p>Tim memberikan estimasi biaya, waktu pengerjaan, dan opsi material.</p></div>
        <div><strong>4</strong><h3>Produksi</h3><p>Part diproses sampai siap digunakan untuk kebutuhan repair maupun produksi.</p></div>
    </div>
</section>

@include('public.partials.contact-form', ['products' => $featuredProducts])
@endsection
