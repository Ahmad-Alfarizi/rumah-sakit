@extends('layouts.admin')
@section('title', 'Detail Pendaftaran')
@section('content')
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl p-6 shadow-sm space-y-2">
        <h2 class="font-bold mb-2">Pasien</h2>
        <p><strong>Nama:</strong> {{ $appointment->patient->name }}</p>
        <p><strong>Identitas:</strong> {{ $appointment->patient->identity_number ?? '-' }}</p>
        <p><strong>Tgl Lahir:</strong> {{ $appointment->patient->birth_date?->format('d M Y') ?? '-' }}</p>
        <p><strong>Gender:</strong> {{ $appointment->patient->gender ?? '-' }}</p>
        <p><strong>Telepon:</strong> {{ $appointment->patient->phone }}</p>
        <p><strong>Alamat:</strong> {{ $appointment->patient->address ?? '-' }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm space-y-2">
        <h2 class="font-bold mb-2">Permintaan</h2>
        <p><strong>Referensi:</strong> {{ $appointment->reference_code }}</p>
        <p><strong>Poliklinik:</strong> {{ $appointment->polyclinic->name }}</p>
        <p><strong>Dokter:</strong> {{ $appointment->doctor?->name ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ $appointment->visit_date->format('d M Y') }}</p>
        <p><strong>Periode:</strong> {{ $appointment->requested_period ?? '-' }}</p>
        <p><strong>Keluhan:</strong> {{ $appointment->complaint ?? '-' }}</p>
        <p><strong>Status:</strong> {{ $appointment->status }}</p>
    </div>
</div>
<form method="POST" action="{{ route('admin.appointments.status', $appointment) }}" class="bg-white rounded-xl p-6 shadow-sm mt-6 space-y-4">
    @csrf @method('PATCH')
    <div>
        <label class="block text-sm font-medium">Status</label>
        <select name="status" class="border rounded px-3 py-2">
            @foreach (['pending','confirmed','rejected','completed','cancelled'] as $st)
                <option value="{{ $st }}" @selected($appointment->status==$st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium">Catatan Admin</label>
        <textarea name="administrative_note" class="w-full border rounded px-3 py-2">{{ $appointment->administrative_note }}</textarea>
    </div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded-lg">Simpan</button>
</form>
@endsection