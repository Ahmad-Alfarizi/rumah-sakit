@extends('layouts.public')
@section('title', 'Profil Rumah Sakit')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <h1 class="text-3xl font-bold">Profil Rumah Sakit</h1>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-bold mb-2">Sejarah</h2>
        <p class="text-slate-600">{{ $profile->history ?? '-' }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-bold mb-2">Visi</h2>
        <p class="text-slate-600">{{ $profile->vision ?? '-' }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-bold mb-2">Misi</h2>
        <p class="text-slate-600">{{ $profile->mission ?? '-' }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-bold mb-2">Tujuan</h2>
        <p class="text-slate-600">{{ $profile->objectives ?? '-' }}</p>
    </div>
</div>
@endsection