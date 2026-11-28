@extends('layouts.admin')
@section('title', 'Edit Jadwal')
@section('content')
<form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Dokter</label>
        <select name="doctor_id" required class="w-full border rounded px-3 py-2">
            @foreach (App\Models\Doctor::orderBy('name')->get() as $d)
                <option value="{{ $d->id }}" @selected($schedule->doctor_id==$d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium">Poliklinik</label>
        <select name="polyclinic_id" class="w-full border rounded px-3 py-2">
            <option value="">-</option>
            @foreach (App\Models\Polyclinic::orderBy('name')->get() as $p)
                <option value="{{ $p->id }}" @selected($schedule->polyclinic_id==$p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium">Hari (0=Minggu..6=Sabtu)</label><input type="number" name="day_of_week" value="{{ $schedule->day_of_week }}" min="0" max="6" required class="w-full border rounded px-3 py-2"></div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium">Mulai</label><input type="time" name="start_time" value="{{ $schedule->start_time }}" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Selesai</label><input type="time" name="end_time" value="{{ $schedule->end_time }}" required class="w-full border rounded px-3 py-2"></div>
    </div>
    <div><label class="block text-sm font-medium">Catatan</label><input name="schedule_note" value="{{ $schedule->schedule_note }}" class="w-full border rounded px-3 py-2"></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection