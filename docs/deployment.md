# Deployment Notes

## Lingkungan

Pisahkan minimal:
- Local development
- Staging untuk UAT
- Production

Jangan menyalin data pasien produksi ke local atau staging.

## Konfigurasi produksi

Contoh variabel yang perlu diatur melalui environment:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.contoh-rumahsakit.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=app_user
DB_PASSWORD=gunakan_secret_manager

SESSION_SECURE_COOKIE=true
```

Nilai di atas hanya contoh nama variabel. Jangan commit `.env` atau kredensial nyata.

## Checklist rilis

1. Backup database dan file upload sebelum deployment.
2. Pasang dependency produksi.
3. Jalankan migration yang telah direview.
4. Jalankan cache konfigurasi/route/view sesuai kebutuhan Laravel.
5. Pastikan storage dan permission benar.
6. Aktifkan HTTPS dan redirect HTTP ke HTTPS.
7. Pastikan `APP_DEBUG=false`.
8. Uji halaman publik, login admin, formulir, email/notifikasi jika ada, dan proses backup.
9. Periksa log setelah rilis.
10. Siapkan prosedur rollback.

## Operasional rutin

- Patch keamanan secara berkala.
- Pantau error aplikasi, kapasitas disk, database, dan masa berlaku sertifikat TLS.
- Backup database dan file secara terpisah serta terenkripsi.
- Uji restore secara berkala, bukan hanya memeriksa bahwa backup berhasil dibuat.
- Tinjau akun admin dan hak akses.
- Periksa kembali jadwal, nomor telepon, dan informasi layanan secara berkala.
