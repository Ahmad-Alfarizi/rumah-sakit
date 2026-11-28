@extends('layouts.app')

@section('title', 'Dokter - Rumah Sakit')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-6">Dokter</h1>
        @if ($doctors->isEmpty())
            <p class="text-slate-500">Belum ada dokter yang dipublikasikan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($doctors as $doctor)
                    <div class="bg-white rounded-lg shadow p-6">
                        @if ($doctor->photo_path)
                            <img src="{{ asset('storage/' . $doctor->photo_path) }}" alt="{{ $doctor->name }}" class="w-full h-48 object-cover rounded mb-4">
                        @endif
                        <h2 class="font-semibold text-lg">{{ $doctor->name }}</h2>
                        <p class="text-sm text-emerald-700">{{ $doctor->specialty }}</p>
                        @if ($doctor->profile)
                            <p class="mt-3 text-sm text-slate-700">{{ $doctor->profile }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection