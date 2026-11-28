@extends('layouts.admin')
@section('title', 'Berita')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Berita</h1>
    <a href="{{ route('admin.articles.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded">Tambah</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50"><tr><th class="px-4 py-3 text-left">Judul</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Aksi</th></tr></thead>
        <tbody>
            @foreach ($articles as $a)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $a->title }}</td>
                    <td class="px-4 py-3">{{ $a->status }}</td>
                    <td class="px-4 py-3">{{ $a->published_at?->format('d M Y') }}</td>
                    <td class="px-4 py-3 space-x-2">
                        <a href="{{ route('admin.articles.edit', $a) }}" class="text-teal-700">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $articles->links() }}</div>
@endsection