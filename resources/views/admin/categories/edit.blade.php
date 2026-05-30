@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')
@section('content')
<form class="panel form" method="POST" action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT') @include('admin.categories._form')</form>
@endsection
