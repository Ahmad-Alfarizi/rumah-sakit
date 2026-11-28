@extends('layouts.admin')
@section('title', 'Pendaftaran')
@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Pendaftaran</h1>
<form method="GET" class="mb-4 flex gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pasien/telepon" class="border rounded px-3 py-2">
    <select name="status" class="border rounded px-3 py-2">
        <option value="">Semua status</option>
        @foreach (['pending','confirmed','rejected','completed','cancelled'] as $st)
            <option value="{{ $st }}" @selected(request('status')==$st)>{{ $st }}</option>
        @endforeach
    </select>
    <button class="bg-teal-600 text-white px-4 py-2 rounded">Filter</button>
</form>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50">
            <tr>
                <th class="px-4 py-3 text-left">Referensi</th>
                <th class="px-4 py-3 text-left">Pasien</th>
                <th class="px-4 py-3 text-left">Poliklinik</th>
                <th class="px-4 py-3 text-left">Dokter</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $a)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $a->reference_code }}</td>
                    <td class="px-4 py-3">{{ $a->patient?->name }}</td>
                    <td class="px-4 py-3">{{ $a->polyclinic?->name }}</td>
                    <td class="px-4 py-3">{{ $a->doctor?->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $a->visit_date->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $a->status }}</td>
                    <td class="px-4 py-3"><a href="{{ route('admin.appointments.show', $a) }}" class="text-teal-700">Detail</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $appointments->links() }}</div>
@endsection