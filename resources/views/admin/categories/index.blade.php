@extends('layouts.admin')
@section('title', 'Kategori')
@section('page_title', 'Kelola Kategori')
@section('content')
<div class="toolbar"><span></span><a class="btn primary" href="{{ route('admin.categories.create') }}">Tambah Kategori</a></div>
<section class="panel"><table><thead><tr><th>Nama</th><th>Slug</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($categories as $category)
<tr><td>{{ $category->name }}</td><td>{{ $category->slug }}</td><td>{{ $category->products_count }}</td><td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="actions"><a href="{{ route('admin.categories.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>
@endforeach
</tbody></table>{{ $categories->links() }}</section>
@endsection
