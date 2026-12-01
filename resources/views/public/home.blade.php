@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="bg-gradient-to-b from-teal-50 to-white py-16">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-8 items-center">
        <div>
            <h1 class="text-4xl font-bold text-teal-800 mb-4">{{ $profile->hospital_name ?? 'Rumah Sakit Sehat Sentosa' }}</h1>
            <p class="text-lg text-slate-600 mb-6">{{ $profile->tagline ?? 'Pelayanan kesehatan terpercaya untuk Anda dan keluarga.' }}</p>
            <div class="flex gap-3">
                <a href="{{ route('appointments.create') }}" class="bg-teal-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-teal-700">Buat Janji Temu</a>
                <a href="{{ route('polyclinics.index') }}" class="border border-teal-600 text-teal-700 px-6 py-3 rounded-lg font-semibold hover:bg-teal-50">Lihat Pelayanan</a>
            </div>
        </div>
        @if ($heroPath)
            <img src="{{ asset('storage/'.$heroPath) }}" alt="{{ $profile->hospital_name ?? 'Rumah Sakit' }}" class="rounded-2xl h-64 w-full object-cover shadow">
        @else
            <div class="bg-teal-200 rounded-2xl h-64 flex items-center justify-center text-teal-700">Foto Rumah Sakit</div>
        @endif
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold mb-6">Pelayanan Unggulan</h2>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($polyclinics as $p)
            <a href="{{ route('polyclinics.show', $p) }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md border border-slate-100">
                <h3 class="font-semibold text-teal-700 mb-2">{{ $p->name }}</h3>
                <p class="text-sm text-slate-600">{{ Str::limit($p->description, 100) }}</p>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold mb-6">Dokter Kami</h2>
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
        @foreach ($doctors as $d)
            <a href="{{ route('doctors.show', $d) }}" class="bg-white rounded-xl p-4 shadow-sm text-center">
                @if ($d->photo_path && file_exists(public_path('storage/' . $d->photo_path)))
                    <img src="{{ asset('storage/' . $d->photo_path) }}" alt="{{ $d->name }}" class="w-24 h-24 mx-auto rounded-full mb-3 object-cover">
                @else
                    <div class="w-24 h-24 mx-auto bg-teal-100 rounded-full mb-3 flex items-center justify-center text-teal-600">Foto</div>
                @endif
                <h3 class="font-semibold">{{ $d->name }}</h3>
                <p class="text-sm text-slate-500">{{ $d->specialty }}</p>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold mb-6">Berita Terbaru</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach ($articles as $a)
            <a href="{{ route('articles.show', $a) }}" class="bg-white rounded-xl overflow-hidden shadow-sm">
                @if ($a->cover_path && file_exists(public_path('storage/' . $a->cover_path)))
                    <img src="{{ asset('storage/' . $a->cover_path) }}" alt="{{ $a->title }}" class="h-40 w-full object-cover">
                @else
                    <div class="h-40 bg-slate-200 flex items-center justify-center text-slate-400">Gambar</div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold mb-1">{{ $a->title }}</h3>
                    <p class="text-xs text-slate-500 mb-2">{{ $a->published_at?->format('d M Y') }}</p>
                    <p class="text-sm text-slate-600">{{ Str::limit($a->excerpt ?? $a->body, 100) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

@if ($galleries->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Galeri</h2>
            <a href="{{ route('gallery.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($galleries as $g)
                @if ($g->image_path && file_exists(public_path('storage/' . $g->image_path)))
                    <img src="{{ asset('storage/' . $g->image_path) }}" alt="{{ $g->title ?? 'Foto' }}" class="rounded-lg aspect-square object-cover w-full">
                @else
                    <div class="bg-slate-200 rounded-lg aspect-square flex items-center justify-center text-slate-500 text-sm">{{ $g->title ?? 'Foto' }}</div>
                @endif
            @endforeach
        </div>
    </section>
@endif
@endsection