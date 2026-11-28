@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Galeri</h1>
    <a href="{{ route('admin.galleries.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded">Tambah</a>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach ($galleries as $g)
        <div class="bg-white rounded-xl p-3 shadow-sm">
            <div class="bg-slate-200 aspect-square rounded mb-2 flex items-center justify-center text-slate-400">{{ $g->title ?? 'Foto' }}</div>
            <p class="text-sm">{{ $g->title }}</p>
            <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600 text-xs">Hapus</button></form>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $galleries->links() }}</div>
@endsection