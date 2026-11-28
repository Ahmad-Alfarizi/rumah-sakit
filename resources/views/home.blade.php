@extends('layouts.app')

@section('title', 'Beranda - Rumah Sakit')

@section('content')
    <section class="bg-emerald-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <h1 class="text-4xl font-bold">Selamat Datang di Website Rumah Sakit</h1>
            <p class="mt-4 max-w-2xl text-emerald-100">
                Situs ini menyediakan informasi layanan, jadwal dokter, dan berita rumah sakit.
                Formulir janji temu merupakan permintaan jadwal, bukan konfirmasi otomatis.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold mb-6">Layanan</h2>
        @if ($services->isEmpty())
            <p class="text-slate-500">Belum ada layanan yang dipublikasikan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-semibold text-lg">{{ $service->name }}</h3>
                        @if ($service->summary)
                            <p class="mt-2 text-sm text-slate-600">{{ $service->summary }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold mb-6">Dokter</h2>
        @if ($doctors->isEmpty())
            <p class="text-slate-500">Belum ada dokter yang dipublikasikan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($doctors as $doctor)
                    <div class="bg-white rounded-lg shadow p-6">
                        @if ($doctor->photo_path)
                            <img src="{{ asset('storage/' . $doctor->photo_path) }}" alt="{{ $doctor->name }}" class="w-full h-40 object-cover rounded mb-4">
                        @endif
                        <h3 class="font-semibold text-lg">{{ $doctor->name }}</h3>
                        <p class="text-sm text-emerald-700">{{ $doctor->specialty }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold mb-6">Berita Terbaru</h2>
        @if ($news->isEmpty())
            <p class="text-slate-500">Belum ada berita yang dipublikasikan.</p>
        @else
            <div class="space-y-4">
                @foreach ($news as $item)
                    <article class="bg-white rounded-lg shadow p-6">
                        @if ($item->cover_path)
                            <img src="{{ asset('storage/' . $item->cover_path) }}" alt="{{ $item->title }}" class="w-full h-40 object-cover rounded mb-4">
                        @endif
                        <h3 class="font-semibold text-lg">{{ $item->title }}</h3>
                        @if ($item->excerpt)
                            <p class="mt-2 text-sm text-slate-600">{{ $item->excerpt }}</p>
                        @endif
                        @if ($item->published_at)
                            <p class="mt-2 text-xs text-slate-400">{{ $item->published_at->format('d M Y') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection