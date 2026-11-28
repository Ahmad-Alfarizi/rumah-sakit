@extends('layouts.public')
@section('title', $article->title)
@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">{{ $article->title }}</h1>
    <p class="text-sm text-slate-500 mb-6">{{ $article->published_at?->format('d M Y') }}</p>
    @if ($article->cover_path && file_exists(public_path('storage/' . $article->cover_path)))
        <img src="{{ asset('storage/' . $article->cover_path) }}" alt="{{ $article->title }}" class="w-full h-64 object-cover rounded-xl mb-6">
    @endif
    <div class="bg-white rounded-xl p-6 shadow-sm prose max-w-none">
        {!! nl2br(e($article->body)) !!}
    </div>
</div>
@endsection