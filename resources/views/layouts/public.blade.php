<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rumah Sakit') - Rumah Sakit Sehat Sentosa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <header class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-teal-700 text-lg">
                <span class="inline-block w-8 h-8 bg-teal-600 rounded"></span>
                Rumah Sakit Sehat Sentosa
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
                <a href="{{ route('profile') }}" class="hover:text-teal-600">Profil</a>
                <a href="{{ route('polyclinics.index') }}" class="hover:text-teal-600">Pelayanan</a>
                <a href="{{ route('doctors.index') }}" class="hover:text-teal-600">Dokter</a>
                <a href="{{ route('schedules.index') }}" class="hover:text-teal-600">Jadwal</a>
                <a href="{{ route('articles.index') }}" class="hover:text-teal-600">Berita</a>
                <a href="{{ route('gallery.index') }}" class="hover:text-teal-600">Galeri</a>
                <a href="{{ route('contact') }}" class="hover:text-teal-600">Kontak</a>
            </nav>
            <a href="{{ route('appointments.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-teal-700">Buat Janji Temu</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-teal-900 text-teal-100 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-bold text-white mb-2">Rumah Sakit Sehat Sentosa</h3>
                <p class="text-sm">Jl. Kesehatan No. 1, Kota Sehat</p>
                <p class="text-sm">Telp: (021) 1234-5678</p>
                <p class="text-sm">Email: info@rssehat.id</p>
            </div>
            <div>
                <h3 class="font-bold text-white mb-2">Tautan</h3>
                <ul class="text-sm space-y-1">
                    <li><a href="{{ route('profile') }}" class="hover:underline">Profil</a></li>
                    <li><a href="{{ route('polyclinics.index') }}" class="hover:underline">Pelayanan</a></li>
                    <li><a href="{{ route('doctors.index') }}" class="hover:underline">Dokter</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:underline">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-white mb-2">Jam Operasional</h3>
                <p class="text-sm">Senin - Jumat: 08.00 - 20.00</p>
                <p class="text-sm">Sabtu: 08.00 - 14.00</p>
                <p class="text-sm">IGD: 24 Jam</p>
            </div>
        </div>
        <div class="text-center text-xs text-teal-300 py-4 border-t border-teal-800">© {{ date('Y') }} Rumah Sakit Sehat Sentosa</div>
    </footer>
</body>
</html>