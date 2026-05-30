@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('page_title', 'Profil Perusahaan')
@section('content')
<form class="panel form" method="POST" action="{{ route('admin.profile.update') }}">
    @csrf @method('PUT')
    <div class="form-grid">
        <label>Nama Perusahaan <input type="text" name="name" value="{{ old('name', $profile->name) }}" required></label>
        <label>Brand <input type="text" name="brand_name" value="{{ old('brand_name', $profile->brand_name) }}"></label>
        <label>Subtitle <input type="text" name="subtitle" value="{{ old('subtitle', $profile->subtitle) }}"></label>
        <label>Tahun Berdiri <input type="number" name="founded_year" value="{{ old('founded_year', $profile->founded_year) }}"></label>
        <label class="full">Deskripsi <textarea name="description" rows="6">{{ old('description', $profile->description) }}</textarea></label>
        <label class="full">Alamat <input type="text" name="address" value="{{ old('address', $profile->address) }}"></label>
        <label>Kota <input type="text" name="city" value="{{ old('city', $profile->city) }}"></label>
        <label>Telepon <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"></label>
        <label>WhatsApp <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}"></label>
        <label>Email <input type="email" name="email" value="{{ old('email', $profile->email) }}"></label>
        <label class="full">Google Maps URL <input type="url" name="maps_url" value="{{ old('maps_url', $profile->maps_url) }}"></label>
        <label>Jam Operasional <input type="text" name="business_hours" value="{{ old('business_hours', $profile->business_hours) }}"></label>
        <label>Meta Title <input type="text" name="meta_title" value="{{ old('meta_title', $profile->meta_title) }}"></label>
        <label class="full">Meta Description <textarea name="meta_description" rows="3">{{ old('meta_description', $profile->meta_description) }}</textarea></label>
    </div>
    <div class="form-actions"><button class="btn primary" type="submit">Simpan Profil</button></div>
</form>
@endsection
