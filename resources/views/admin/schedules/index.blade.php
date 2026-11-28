@extends('layouts.admin')
@section('title', 'Jadwal')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Jadwal Dokter</h1>
    <a href="{{ route('admin.schedules.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded">Tambah</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50"><tr><th class="px-4 py-3 text-left">Dokter</th><th class="px-4 py-3 text-left">Poliklinik</th><th class="px-4 py-3 text-left">Hari</th><th class="px-4 py-3 text-left">Jam</th><th class="px-4 py-3 text-left">Aksi</th></tr></thead>
        <tbody>
            @foreach ($schedules as $s)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $s->doctor?->name }}</td>
                    <td class="px-4 py-3">{{ $s->polyclinic?->name }}</td>
                    <td class="px-4 py-3">{{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$s->day_of_week] }}</td>
                    <td class="px-4 py-3">{{ $s->start_time }} - {{ $s->end_time }}</td>
                    <td class="px-4 py-3 space-x-2">
                        <a href="{{ route('admin.schedules.edit', $s) }}" class="text-teal-700">Edit</a>
                        <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $schedules->links() }}</div>
@endsection