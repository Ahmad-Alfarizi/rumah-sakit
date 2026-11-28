@extends('layouts.public')
@section('title', 'Kontak')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8">
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h1 class="text-3xl font-bold mb-4">Kontak</h1>
        <p class="mb-2"><strong>Alamat:</strong> {{ $profile->address ?? '-' }}</p>
        <p class="mb-2"><strong>Telepon:</strong> {{ $profile->phone ?? '-' }}</p>
        <p class="mb-2"><strong>Email:</strong> {{ $profile->email ?? '-' }}</p>
        <p class="mb-2"><strong>Jam Operasional:</strong> {{ $profile->operating_hours ?? '-' }}</p>
        <p class="mb-2"><strong>Darurat:</strong> {{ $profile->emergency_phone ?? '-' }}</p>
    </div>
    <div class="bg-slate-200 rounded-xl flex items-center justify-center text-slate-500">Peta Lokasi</div>
</div>
@endsection