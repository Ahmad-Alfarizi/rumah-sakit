@extends('layouts.admin')
@section('title', 'Tambah Pengguna')
@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="bg-white rounded-xl p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf
    <div><label class="block text-sm font-medium">Nama</label><input name="name" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Password</label><input type="password" name="password" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm font-medium">Role</label>
        <select name="role" class="w-full border rounded px-3 py-2">
            <option value="super_admin">Super Admin</option>
            <option value="content_admin">Content Admin</option>
            <option value="registration_staff">Registration Staff</option>
        </select>
    </div>
    <div><label class="inline-flex items-center"><input type="checkbox" name="is_active" value="1" checked> Aktif</label></div>
    <button class="bg-teal-600 text-white px-6 py-2 rounded">Simpan</button>
</form>
@endsection