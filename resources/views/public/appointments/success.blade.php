@extends('layouts.public')
@section('title', 'Permintaan Diterima')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 text-center">
    <div class="bg-white rounded-xl shadow-sm p-8">
        <h1 class="text-2xl font-bold text-teal-700 mb-4">Permintaan Janji Temu Diterima</h1>
        <p class="text-slate-600 mb-4">Nomor referensi Anda:</p>
        <p class="text-3xl font-mono font-bold text-teal-800 mb-4">{{ $appointment->reference_code }}</p>
        <p class="text-slate-600 mb-2">Pasien: {{ $appointment->patient->name }}</p>
        <p class="text-slate-600 mb-2">Poliklinik: {{ $appointment->polyclinic->name }}</p>
        <p class="text-slate-600 mb-4">Tanggal: {{ $appointment->visit_date->format('d M Y') }}</p>
        <p class="text-sm text-slate-500">Jadwal belum terkonfirmasi. Petugas akan menghubungi Anda melalui nomor telepon yang diberikan.</p>
        <a href="{{ route('home') }}" class="inline-block mt-6 bg-teal-600 text-white px-6 py-2 rounded-lg">Kembali ke Beranda</a>
    </div>
</div>
@endsection