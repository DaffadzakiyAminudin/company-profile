@extends('layouts.admin')
@section('title', $product->name)
@section('page_title', $product->name)
@section('content')
<section class="panel"><p>{{ $product->description }}</p><a href="{{ route('admin.products.edit', $product) }}">Edit produk</a></section>
@endsection
