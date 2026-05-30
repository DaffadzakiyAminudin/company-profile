@extends('layouts.app')
@section('title', $product->name.' | CV Anugerah Sukses Sejahtera')
@section('description', $product->short_description)

@section('hero')
<section class="page-hero container"><p class="eyebrow">Detail Produk</p><h1>{{ $product->name }}</h1><p>{{ $product->tag }}</p></section>
@endsection

@section('content')
<section class="section container product-detail">
    <div><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></div>
    <div>
        <span class="badge">{{ $product->category?->name }}</span>
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->description ?: $product->short_description }}</p>
        @if($product->specs)
            <h3>Keunggulan / Spesifikasi</h3>
            <ul>
                @foreach($product->specs as $spec)
                    <li>{{ $spec }}</li>
                @endforeach
            </ul>
        @endif
        <a class="btn primary" href="{{ route('home') }}#kontak">Minta Penawaran</a>
    </div>
</section>
@if($relatedProducts->isNotEmpty())
<section class="section container">
    <div class="section-heading"><p class="eyebrow">Produk Terkait</p><h2>Rekomendasi lain</h2></div>
    <div class="product-grid small">
        @foreach($relatedProducts as $related)
            <article class="product-card"><img src="{{ $related->imageUrl() }}" alt="{{ $related->name }}"><div class="product-body"><h3>{{ $related->name }}</h3><p>{{ $related->short_description }}</p><a href="{{ route('products.show', $related) }}" class="text-link">Detail</a></div></article>
        @endforeach
    </div>
</section>
@endif
@include('public.partials.contact-form', ['products' => collect([$product])])
@endsection
