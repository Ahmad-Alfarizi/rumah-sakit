@extends('layouts.admin')
@section('title', 'Profil Rumah Sakit')
@section('content')
<form method="POST" action="{{ route('admin.hospital-profile.update') }}" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-3xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Nama Rumah Sakit</label><input name="hospital_name" value="{{ $profile->hospital_name }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Tagline</label><input name="tagline" value="{{ $profile->tagline }}" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Sejarah</label><textarea name="history" class="w-full border rounded px-3 py-2">{{ $profile->history }}</textarea></div>
    <div><label class="block text-sm font-medium">Visi</label><textarea name="vision" class="w-full border rounded px-3 py-2">{{ $profile->vision }}</textarea></div>
    <div><label class="block text-sm font-medium">Misi</label><textarea name="mission" class="w-full border rounded px-3 py-2">{{ $profile->mission }}</textarea></div>
    <div><label class="block text-sm font-medium">Tujuan</label><textarea name="objectives" class="w-full border rounded px-3 py-2">{{ $profile->objectives }}</textarea></div>
    <div><label class="block text-sm font-medium">Alamat</label><textarea name="address" class="w-full border rounded px-3 py-2">{{ $profile->address }}</textarea></div>
    <div class="grid md:grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium">Telepon</label><input name="phone" value="{{ $profile->phone }}" class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Email</label><input name="email" value="{{ $profile->email }}" class="w-full border rounded px-3 py-2"></div>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium">Telepon Darurat</label><input name="emergency_phone" value="{{ $profile->emergency_phone }}" class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Jam Operasional</label><input name="operating_hours" value="{{ $profile->operating_hours }}" class="w-full border rounded px-3 py-2"></div>
    </div>
    <div><label class="block text-sm font-medium">URL Peta</label><input name="map_url" value="{{ $profile->map_url }}" class="w-full border rounded px-3 py-2"></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection