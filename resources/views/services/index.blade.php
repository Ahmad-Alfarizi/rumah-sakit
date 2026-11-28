@extends('layouts.app')

@section('title', 'Layanan - Rumah Sakit')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-6">Layanan</h1>
        @if ($services->isEmpty())
            <p class="text-slate-500">Belum ada layanan yang dipublikasikan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="font-semibold text-lg">{{ $service->name }}</h2>
                        @if ($service->summary)
                            <p class="mt-2 text-sm text-slate-600">{{ $service->summary }}</p>
                        @endif
                        @if ($service->description)
                            <p class="mt-3 text-sm text-slate-700">{{ $service->description }}</p>
                        @endif
                        @if ($service->location_text)
                            <p class="mt-2 text-xs text-slate-400">Lokasi: {{ $service->location_text }}</p>
                        @endif
                        @if ($service->operating_hours)
                            <p class="text-xs text-slate-400">Jam operasional: {{ $service->operating_hours }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection