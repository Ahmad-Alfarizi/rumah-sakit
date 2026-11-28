@extends('layouts.public')
@section('title', 'Galeri')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Galeri</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($galleries as $g)
            <div class="bg-slate-200 rounded-lg aspect-square flex items-center justify-center text-slate-500 text-sm">{{ $g->title ?? 'Foto' }}</div>
        @endforeach
    </div>
    <div class="mt-6">{{ $galleries->links() }}</div>
</div>
@endsection