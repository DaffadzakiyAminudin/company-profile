@extends('layouts.app')
@section('title', 'Katalog Produk | CV Anugerah Sukses Sejahtera')
@section('description', 'Katalog produk seal, rubber part, dan machining CV Anugerah Sukses Sejahtera.')

@section('hero')
<section class="page-hero container"><p class="eyebrow">Katalog Produk</p><h1>Produk seal, rubber part, dan machining.</h1><p>Gunakan pencarian atau filter kategori untuk menemukan produk yang sesuai.</p></section>
@endsection

@section('content')
<section class="section container">
    <form class="filter-bar" method="GET" action="{{ route('products.index') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk...">
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn primary" type="submit">Cari</button>
    </form>
    <div class="product-grid">
        @forelse($products as $product)
            <article class="product-card">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                <div class="product-body">
                    <span>{{ $product->category?->name }} · {{ $product->tag }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->short_description }}</p>
                    <a href="{{ route('products.show', $product) }}" class="text-link">Detail produk</a>
                </div>
            </article>
        @empty
            <p>Produk tidak ditemukan.</p>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $products->links() }}</div>
</section>
@endsection
