@extends('layouts.public')
@section('title', $doctor->name)
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white rounded-xl p-6 shadow-sm text-center">
            @if ($doctor->photo_path && file_exists(public_path('storage/' . $doctor->photo_path)))
                <img src="{{ asset('storage/' . $doctor->photo_path) }}" alt="{{ $doctor->name }}" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover">
            @else
                <div class="w-32 h-32 mx-auto bg-teal-100 rounded-full mb-4 flex items-center justify-center text-teal-600">Foto</div>
            @endif
            <h1 class="text-2xl font-bold">{{ $doctor->name }}</h1>
            <p class="text-teal-700 font-medium">{{ $doctor->specialty }}</p>
            <p class="text-sm text-slate-500">{{ $doctor->polyclinic?->name }}</p>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl p-6 shadow-sm">
            <h2 class="font-bold mb-2">Profil</h2>
            <p class="text-slate-600 mb-4">{{ $doctor->profile }}</p>
            <h2 class="font-bold mb-2">Jadwal Praktik</h2>
            <ul class="text-sm text-slate-600 space-y-1">
                @foreach ($doctor->schedules as $s)
                    <li>{{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$s->day_of_week] }}: {{ $s->start_time }} - {{ $s->end_time }} ({{ $s->polyclinic?->name }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection