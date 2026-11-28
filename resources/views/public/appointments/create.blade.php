@extends('layouts.public')
@section('title', 'Pendaftaran Online')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">Pendaftaran Online</h1>
    <p class="text-slate-600 mb-6">Pendaftaran merupakan permintaan jadwal, bukan konfirmasi otomatis. Petugas akan menghubungi Anda untuk konfirmasi.</p>
    <form method="POST" action="{{ route('appointments.store') }}" class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Nama Pasien</label>
            <input name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
            @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Nomor Identitas (opsional)</label>
                <input name="identity_number" value="{{ old('identity_number') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Tanggal Lahir</label>
                <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Jenis Kelamin</label>
                <select name="gender" class="w-full border rounded px-3 py-2">
                    <option value="">-</option>
                    <option value="laki-laki" @selected(old('gender')=='laki-laki')>Laki-laki</option>
                    <option value="perempuan" @selected(old('gender')=='perempuan')>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Nomor Telepon</label>
                <input name="phone" value="{{ old('phone') }}" required class="w-full border rounded px-3 py-2">
                @error('phone')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Alamat</label>
            <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address') }}</textarea>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Poliklinik</label>
                <select name="polyclinic_id" required class="w-full border rounded px-3 py-2">
                    <option value="">Pilih</option>
                    @foreach ($polyclinics as $p)
                        <option value="{{ $p->id }}" @selected(old('polyclinic_id')==$p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
                @error('polyclinic_id')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Dokter (opsional)</label>
                <select name="doctor_id" class="w-full border rounded px-3 py-2">
                    <option value="">Bebas</option>
                    @foreach ($doctors as $d)
                        <option value="{{ $d->id }}" @selected(old('doctor_id')==$d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Tanggal Kunjungan</label>
                <input type="date" name="visit_date" value="{{ old('visit_date') }}" required class="w-full border rounded px-3 py-2">
                @error('visit_date')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Rentang Waktu</label>
                <select name="requested_period" class="w-full border rounded px-3 py-2">
                    <option value="pagi">Pagi</option>
                    <option value="siang">Siang</option>
                    <option value="sore">Sore</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Keluhan</label>
            <textarea name="complaint" class="w-full border rounded px-3 py-2" maxlength="1000">{{ old('complaint') }}</textarea>
        </div>
        <button class="bg-teal-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-teal-700">Kirim Permintaan</button>
    </form>
</div>
@endsection