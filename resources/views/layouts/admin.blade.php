<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Admin RS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-teal-900 text-teal-100 p-4 hidden md:block">
            <h2 class="text-white font-bold text-lg mb-6">Admin Panel</h2>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Dashboard</a>
                <a href="{{ route('admin.polyclinics.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Poliklinik</a>
                <a href="{{ route('admin.doctors.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Dokter</a>
                <a href="{{ route('admin.schedules.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Jadwal</a>
                <a href="{{ route('admin.appointments.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Pendaftaran</a>
                <a href="{{ route('admin.articles.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Berita</a>
                <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Galeri</a>
                <a href="{{ route('admin.hospital-profile.edit') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Profil RS</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-teal-800">Pengguna</a>
            </nav>
        </aside>
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm h-14 flex items-center justify-between px-6">
                <span class="font-semibold">@yield('title', 'Admin')</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-teal-700 hover:underline">Keluar</button>
                </form>
            </header>
            <main class="p-6">
                @if (session('success'))
                    <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>