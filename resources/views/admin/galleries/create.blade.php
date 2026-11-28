@extends('layouts.admin')
@section('title', 'Tambah Galeri')
@section('content')
<form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf
    <div><label class="block text-sm font-medium">Judul</label><input name="title" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Gambar</label><input type="file" name="image" required class="w-full"></div>
    <div><label class="block text-sm font-medium">Kategori</label><input name="category" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Deskripsi</label><textarea name="description" class="w-full border rounded px-3 py-2"></textarea></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection