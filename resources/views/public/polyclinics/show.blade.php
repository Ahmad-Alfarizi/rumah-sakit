@extends('layouts.public')
@section('title', $polyclinic->name)
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-4">{{ $polyclinic->name }}</h1>
    <p class="text-slate-600 mb-6">{{ $polyclinic->description }}</p>
    <h2 class="text-xl font-bold mb-4">Dokter</h2>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
        @foreach ($polyclinic->doctors as $d)
            <a href="{{ route('doctors.show', $d) }}" class="bg-white rounded-lg p-4 shadow-sm">
                <h3 class="font-semibold">{{ $d->name }}</h3>
                <p class="text-sm text-slate-500">{{ $d->specialty }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection