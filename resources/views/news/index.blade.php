@extends('layouts.app')

@section('title', 'Berita - Rumah Sakit')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-6">Berita</h1>
        @if ($news->isEmpty())
            <p class="text-slate-500">Belum ada berita yang dipublikasikan.</p>
        @else
            <div class="space-y-4">
                @foreach ($news as $item)
                    <article class="bg-white rounded-lg shadow p-6">
                        @if ($item->cover_path)
                            <img src="{{ asset('storage/' . $item->cover_path) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover rounded mb-4">
                        @endif
                        <h2 class="font-semibold text-lg">{{ $item->title }}</h2>
                        @if ($item->excerpt)
                            <p class="mt-2 text-sm text-slate-600">{{ $item->excerpt }}</p>
                        @endif
                        <p class="mt-3 text-sm text-slate-700">{{ $item->body }}</p>
                        @if ($item->published_at)
                            <p class="mt-2 text-xs text-slate-400">{{ $item->published_at->format('d M Y') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection