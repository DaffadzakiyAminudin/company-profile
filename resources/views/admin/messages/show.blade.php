@extends('layouts.admin')
@section('title', 'Detail Pesan')
@section('page_title', 'Detail Pesan')
@section('content')
<section class="panel message-detail">
    <h2>{{ $message->subject ?? 'Tanpa subjek' }}</h2>
    <p><strong>Nama:</strong> {{ $message->name }}</p>
    <p><strong>Email:</strong> {{ $message->email ?? '-' }}</p>
    <p><strong>Telepon:</strong> {{ $message->phone ?? '-' }}</p>
    <p><strong>Produk:</strong> {{ $message->product?->name ?? '-' }}</p>
    <p><strong>Pesan:</strong></p>
    <div class="message-box">{{ $message->message }}</div>
    <form method="POST" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PUT')<label>Status <select name="status"><option value="baru" @selected($message->status === 'baru')>Baru</option><option value="diproses" @selected($message->status === 'diproses')>Diproses</option><option value="selesai" @selected($message->status === 'selesai')>Selesai</option></select></label><button class="btn primary">Update Status</button></form>
    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="danger-btn">Hapus Pesan</button></form>
</section>
@endsection
