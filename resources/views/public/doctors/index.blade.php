@extends('layouts.public')
@section('title', 'Dokter')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Daftar Dokter</h1>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($doctors as $d)
            <a href="{{ route('doctors.show', $d) }}" class="bg-white rounded-xl p-6 shadow-sm border text-center">
                @if ($d->photo_path && file_exists(public_path('storage/' . $d->photo_path)))
                    <img src="{{ asset('storage/' . $d->photo_path) }}" alt="{{ $d->name }}" class="w-20 h-20 mx-auto rounded-full mb-3 object-cover">
                @else
                    <div class="w-20 h-20 mx-auto bg-teal-100 rounded-full mb-3 flex items-center justify-center text-teal-600">Foto</div>
                @endif
                <h2 class="font-semibold">{{ $d->name }}</h2>
                <p class="text-sm text-slate-500">{{ $d->specialty }}</p>
                <p class="text-xs text-slate-400">{{ $d->polyclinic?->name }}</p>
            </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $doctors->links() }}</div>
</div>
@endsection