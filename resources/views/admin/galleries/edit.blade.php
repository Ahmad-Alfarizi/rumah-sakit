@extends('layouts.admin')
@section('title', 'Edit Galeri')
@section('content')
<form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Judul</label><input name="title" value="{{ $gallery->title }}" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Gambar Baru</label><input type="file" name="image" class="w-full"></div>
    <div><label class="block text-sm font-medium">Kategori</label><input name="category" value="{{ $gallery->category }}" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Deskripsi</label><textarea name="description" class="w-full border rounded px-3 py-2">{{ $gallery->description }}</textarea></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection