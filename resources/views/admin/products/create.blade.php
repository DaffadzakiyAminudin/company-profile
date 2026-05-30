@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')
@section('content')
<form class="panel form" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">@csrf @include('admin.products._form')</form>
@endsection
