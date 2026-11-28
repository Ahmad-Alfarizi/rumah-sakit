@extends('layouts.admin')
@section('title', 'Edit Poliklinik')
@section('content')
<form method="POST" action="{{ route('admin.polyclinics.update', $polyclinic) }}" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Nama</label><input name="name" value="{{ $polyclinic->name }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Deskripsi</label><textarea name="description" class="w-full border rounded px-3 py-2">{{ $polyclinic->description }}</textarea></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection