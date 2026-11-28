@extends('layouts.admin')
@section('title', 'Tambah Berita')
@section('content')
<form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-3xl">
    @csrf
    <div><label class="block text-sm font-medium">Judul</label><input name="title" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Ringkasan</label><textarea name="excerpt" class="w-full border rounded px-3 py-2"></textarea></div>
    <div><label class="block text-sm font-medium">Isi</label><textarea name="body" rows="8" required class="w-full border rounded px-3 py-2"></textarea></div>
    <div><label class="block text-sm font-medium">Gambar</label><input type="file" name="cover" class="w-full"></div>
    <div><label class="block text-sm font-medium">Status</label>
        <select name="status" class="border rounded px-3 py-2">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
        </select>
    </div>
    <div><label class="block text-sm font-medium">Tanggal Publikasi</label><input type="datetime-local" name="published_at" class="border rounded px-3 py-2"></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection