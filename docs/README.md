# Website Rumah Sakit

Dokumentasi awal untuk membangun website rumah sakit berbasis PHP. Dokumen ini menjadi acuan produk, desain, implementasi, dan pengujian. Isi yang masih bergantung pada kebijakan rumah sakit ditandai sebagai **perlu konfirmasi**.

## Asumsi proyek

- Backend: PHP 8.3+ dengan Laravel.
- Database: MySQL 8.
- Tampilan server-rendered: Blade, HTML, CSS, JavaScript.
- Bahasa antarmuka awal: Bahasa Indonesia.
- Zona waktu aplikasi: Asia/Jakarta (dapat diubah sesuai lokasi rumah sakit).
- Website publik dipisahkan secara logis dari area admin.
- Formulir janji temu adalah permintaan jadwal, bukan konfirmasi otomatis dan bukan layanan gawat darurat.

## Isi dokumentasi

| Dokumen | Kegunaan |
|---|---|
| `product-brief.md` | Ringkasan masalah, sasaran, dan batas proyek |
| `mvp.md` | Fitur versi pertama dan kriteria penerimaan |
| `design.md` | Prinsip UI/UX, halaman, komponen, dan responsivitas |
| `requirements.md` | Kebutuhan fungsional dan nonfungsional |
| `architecture.md` | Struktur aplikasi dan keputusan teknis |
| `database.md` | Entitas, relasi, dan rancangan tabel |
| `security-privacy.md` | Kontrol keamanan dan perlindungan data |
| `testing.md` | Strategi serta skenario pengujian |
| `roadmap.md` | Urutan pengerjaan dan definisi selesai |
| `deployment.md` | Konfigurasi lingkungan dan rilis |

## Sebelum implementasi

Konfirmasikan nama resmi rumah sakit, alamat, nomor telepon, daftar layanan, dokter, jadwal, kebijakan pendaftaran, serta kontak untuk keadaan darurat. Jangan mengisi informasi medis, tarif, akreditasi, atau klaim layanan dengan data rekaan.

## Menjalankan proyek (rencana)

Perintah berikut berlaku setelah repository Laravel dibuat:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

Sesuaikan konfigurasi database di `.env`. Untuk produksi, gunakan web server seperti Nginx atau Apache dan PHP-FPM; jangan gunakan `artisan serve`.
