@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('content')
<div class="stats-cards">
    <div><span>Total Produk</span><strong>{{ $productCount }}</strong></div>
    <div><span>Kategori</span><strong>{{ $categoryCount }}</strong></div>
    <div><span>Pesan Masuk</span><strong>{{ $messageCount }}</strong></div>
</div>
<section class="panel">
    <div class="panel-header"><h2>Pesan terbaru</h2><a href="{{ route('admin.messages.index') }}">Lihat semua</a></div>
    <table>
        <thead><tr><th>Nama</th><th>Subjek</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
        @forelse($newMessages as $message)
            <tr><td>{{ $message->name }}</td><td><a href="{{ route('admin.messages.show', $message) }}">{{ $message->subject ?? 'Tanpa subjek' }}</a></td><td>{{ $message->status }}</td><td>{{ $message->created_at->format('d M Y') }}</td></tr>
        @empty
            <tr><td colspan="4">Belum ada pesan.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
