@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')
@section('content')
<form class="panel form" method="POST" action="{{ route('admin.categories.store') }}">@csrf @include('admin.categories._form')</form>
@endsection
