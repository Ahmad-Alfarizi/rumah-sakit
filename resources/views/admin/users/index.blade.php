@extends('layouts.admin')
@section('title', 'Pengguna')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded">Tambah</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-teal-50"><tr><th class="px-4 py-3 text-left">Nama</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Role</th><th class="px-4 py-3 text-left">Aktif</th><th class="px-4 py-3 text-left">Aksi</th></tr></thead>
        <tbody>
            @foreach ($users as $u)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $u->name }}</td>
                    <td class="px-4 py-3">{{ $u->email }}</td>
                    <td class="px-4 py-3">{{ $u->role }}</td>
                    <td class="px-4 py-3">{{ $u->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-4 py-3 space-x-2">
                        <a href="{{ route('admin.users.edit', $u) }}" class="text-teal-700">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection