@extends('layouts.admin')
@section('title', 'Dokter')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Dokter</h1>
    <a href="{{ route('admin.doctors.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded">Tambah</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50"><tr><th class="px-4 py-3 text-left">Nama</th><th class="px-4 py-3 text-left">Spesialisasi</th><th class="px-4 py-3 text-left">Poliklinik</th><th class="px-4 py-3 text-left">Publikasi</th><th class="px-4 py-3 text-left">Aksi</th></tr></thead>
        <tbody>
            @foreach ($doctors as $d)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $d->name }}</td>
                    <td class="px-4 py-3">{{ $d->specialty }}</td>
                    <td class="px-4 py-3">{{ $d->polyclinic?->name }}</td>
                    <td class="px-4 py-3">{{ $d->is_published ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-4 py-3 space-x-2">
                        <a href="{{ route('admin.doctors.edit', $d) }}" class="text-teal-700">Edit</a>
                        <form method="POST" action="{{ route('admin.doctors.destroy', $d) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $doctors->links() }}</div>
@endsection