@extends('layouts.public')
@section('title', 'Galeri')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Galeri</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($galleries as $g)
            @if ($g->image_path && file_exists(public_path('storage/' . $g->image_path)))
                <img src="{{ asset('storage/' . $g->image_path) }}" alt="{{ $g->title ?? 'Foto' }}" class="rounded-lg aspect-square object-cover w-full">
            @else
                <div class="bg-slate-200 rounded-lg aspect-square flex items-center justify-center text-slate-500 text-sm">{{ $g->title ?? 'Foto' }}</div>
            @endif
        @endforeach
    </div>
    <div class="mt-6">{{ $galleries->links() }}</div>
</div>
@endsection