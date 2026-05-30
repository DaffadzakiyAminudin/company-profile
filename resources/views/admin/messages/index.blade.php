@extends('layouts.admin')
@section('title', 'Pesan Masuk')
@section('page_title', 'Pesan Masuk')
@section('content')
<section class="panel"><table><thead><tr><th>Nama</th><th>Kontak</th><th>Produk</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
@foreach($messages as $message)
<tr><td>{{ $message->name }}<br><small>{{ $message->subject }}</small></td><td>{{ $message->phone }}<br>{{ $message->email }}</td><td>{{ $message->product?->name ?? '-' }}</td><td>{{ $message->status }}</td><td>{{ $message->created_at->format('d M Y H:i') }}</td><td><a href="{{ route('admin.messages.show', $message) }}">Buka</a></td></tr>
@endforeach
</tbody></table>{{ $messages->links() }}</section>
@endsection
