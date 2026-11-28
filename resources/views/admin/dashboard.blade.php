@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>
<div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    @foreach ($stats as $key => $val)
        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-slate-500">{{ ucfirst($key) }}</p>
            <p class="text-3xl font-bold text-teal-700">{{ $val }}</p>
        </div>
    @endforeach
</div>
<h2 class="text-xl font-bold mb-4">Pendaftaran Terbaru</h2>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50">
            <tr>
                <th class="px-4 py-3 text-left">Referensi</th>
                <th class="px-4 py-3 text-left">Pasien</th>
                <th class="px-4 py-3 text-left">Poliklinik</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-left">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recent as $a)
                <tr class="border-t">
                    <td class="px-4 py-3"><a href="{{ route('admin.appointments.show', $a) }}" class="text-teal-700">{{ $a->reference_code }}</a></td>
                    <td class="px-4 py-3">{{ $a->patient?->name }}</td>
                    <td class="px-4 py-3">{{ $a->polyclinic?->name }}</td>
                    <td class="px-4 py-3">{{ $a->visit_date->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $a->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection