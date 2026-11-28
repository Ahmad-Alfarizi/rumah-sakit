<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Doctor;
use App\Models\Gallery;
use App\Models\HospitalProfile;
use App\Models\Polyclinic;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@rssehat.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        HospitalProfile::create([
            'hospital_name' => 'Rumah Sakit Sehat Sentosa',
            'tagline' => 'Pelayanan kesehatan terpercaya untuk Anda dan keluarga.',
            'history' => 'Rumah sakit ini didirikan sebagai contoh data demonstrasi.',
            'vision' => 'Menjadi rumah sakit pilihan masyarakat.',
            'mission' => 'Memberikan pelayanan kesehatan yang bermutu dan berkesinambungan.',
            'objectives' => 'Meningkatkan kualitas hidup masyarakat.',
            'address' => 'Jl. Kesehatan No. 1, Kota Sehat',
            'phone' => '(021) 1234-5678',
            'email' => 'info@rssehat.id',
            'emergency_phone' => '(021) 9999-0000',
            'operating_hours' => 'Senin-Jumat 08.00-20.00; Sabtu 08.00-14.00; IGD 24 jam',
        ]);

        $spec = Specialization::create(['name' => 'Penyakit Dalam', 'slug' => 'penyakit-dalam', 'description' => 'Spesialis penyakit dalam']);
        $poly = Polyclinic::create(['name' => 'Poli Penyakit Dalam', 'slug' => 'poli-penyakit-dalam', 'description' => 'Pelayanan penyakit dalam']);

        Doctor::create([
            'name' => 'dr. Contoh (Demo)',
            'slug' => 'dr-contoh-demo',
            'specialization_id' => $spec->id,
            'polyclinic_id' => $poly->id,
            'specialty' => 'Spesialis Penyakit Dalam',
            'profile' => 'Data dokter demonstrasi.',
            'is_published' => true,
        ]);

        Article::create([
            'title' => 'Pengumuman Layanan (Demo)',
            'slug' => 'pengumuman-layanan-demo',
            'excerpt' => 'Ini adalah data demonstrasi.',
            'body' => 'Konten berita demonstrasi. Data ini hanya untuk pengembangan.',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => 1,
        ]);

        Gallery::create([
            'title' => 'Foto Bangunan (Demo)',
            'image_path' => 'gallery/demo.jpg',
            'category' => 'bangunan',
            'description' => 'Data demonstrasi',
        ]);
    }
}
