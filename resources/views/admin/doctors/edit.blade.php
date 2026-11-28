@extends('layouts.admin')
@section('title', 'Edit Dokter')
@section('content')
<form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Nama</label><input name="name" value="{{ $doctor->name }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Spesialisasi</label>
        <select name="specialization_id" class="w-full border rounded px-3 py-2">
            <option value="">-</option>
            @foreach (App\Models\Specialization::orderBy('name')->get() as $s)
                <option value="{{ $s->id }}" @selected($doctor->specialization_id==$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium">Poliklinik</label>
        <select name="polyclinic_id" class="w-full border rounded px-3 py-2">
            <option value="">-</option>
            @foreach (App\Models\Polyclinic::orderBy('name')->get() as $p)
                <option value="{{ $p->id }}" @selected($doctor->polyclinic_id==$p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium">Spesialis (teks)</label><input name="specialty" value="{{ $doctor->specialty }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Profil</label><textarea name="profile" class="w-full border rounded px-3 py-2">{{ $doctor->profile }}</textarea></div>
    <div><label class="block text-sm font-medium">Foto</label><input type="file" name="photo" class="w-full"></div>
    <div><label class="inline-flex items-center"><input type="checkbox" name="is_published" value="1" @checked($doctor->is_published)> Publikasikan</label></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection