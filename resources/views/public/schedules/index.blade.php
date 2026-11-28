@extends('layouts.public')
@section('title', 'Jadwal Dokter')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Jadwal Dokter</h1>
    <form method="GET" class="mb-6 flex gap-3">
        <input type="text" name="doctor" value="{{ request('doctor') }}" placeholder="Cari dokter" class="border rounded px-3 py-2">
        <select name="polyclinic" class="border rounded px-3 py-2">
            <option value="">Semua poliklinik</option>
            @foreach ($polyclinics as $p)
                <option value="{{ $p->id }}" @selected(request('polyclinic') == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <button class="bg-teal-600 text-white px-4 py-2 rounded">Filter</button>
    </form>
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-teal-50">
                <tr>
                    <th class="px-4 py-3 text-left">Dokter</th>
                    <th class="px-4 py-3 text-left">Poliklinik</th>
                    <th class="px-4 py-3 text-left">Hari</th>
                    <th class="px-4 py-3 text-left">Jam</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $s)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $s->doctor?->name }}</td>
                        <td class="px-4 py-3">{{ $s->polyclinic?->name }}</td>
                        <td class="px-4 py-3">{{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$s->day_of_week] }}</td>
                        <td class="px-4 py-3">{{ $s->start_time }} - {{ $s->end_time }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $schedules->links() }}</div>
</div>
@endsection