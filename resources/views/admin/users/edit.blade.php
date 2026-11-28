@extends('layouts.admin')
@section('title', 'Edit Pengguna')
@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div><label class="block text-sm font-medium">Nama</label><input name="name" value="{{ $user->name }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" value="{{ $user->email }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Konfirmasi Password</label><input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Role</label>
        <select name="role" class="w-full border rounded px-3 py-2">
            @foreach (['super_admin','content_admin','registration_staff'] as $r)
                <option value="{{ $r }}" @selected($user->role==$r)>{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="inline-flex items-center"><input type="checkbox" name="is_active" value="1" @checked($user->is_active)> Aktif</label></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection