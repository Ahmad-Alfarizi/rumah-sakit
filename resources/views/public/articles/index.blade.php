@extends('layouts.public')
@section('title', 'Berita')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Berita & Informasi</h1>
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
    <div class="mt-6">{{ $articles->links() }}</div>
</div>
@endsection