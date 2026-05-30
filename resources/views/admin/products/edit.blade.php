@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')
@section('content')
<form class="panel form" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.products._form')</form>
@endsection
