@extends('layouts.admin')
@section('title', 'Produk')
@section('page_title', 'Kelola Produk')
@section('content')
<div class="toolbar"><form><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."><button>Cari</button></form><a class="btn primary" href="{{ route('admin.products.create') }}">Tambah Produk</a></div>
<section class="panel"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Unggulan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($products as $product)
<tr><td><strong>{{ $product->name }}</strong><br><small>{{ $product->tag }}</small></td><td>{{ $product->category?->name ?? '-' }}</td><td>{{ $product->is_featured ? 'Ya' : 'Tidak' }}</td><td>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="actions"><a href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>
@endforeach
</tbody></table>{{ $products->links() }}</section>
@endsection
