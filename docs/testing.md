# Testing Strategy

## Pendekatan

Utamakan pengujian otomatis untuk aturan bisnis dan akses admin, lalu lakukan pengujian manual pada tampilan lintas perangkat. Gunakan data fiktif; jangan memakai data pasien nyata pada lingkungan pengembangan atau staging.

## Unit tests
- Pembuatan kode referensi unik.
- Aturan transisi status janji temu.
- Validasi tanggal dan rentang waktu.
- Otorisasi role untuk tindakan admin.

## Feature tests
- Pengunjung dapat membuka halaman publik.
- Konten draft tidak muncul di halaman publik.
- Form janji temu menolak field wajib kosong dan tanggal lampau.
- Form valid membuat satu record berstatus `pending`.
- Pengiriman berulang tidak membuat duplikasi yang tidak diinginkan.
- Pengunjung tidak dapat mengakses halaman admin.
- Admin tanpa izin tidak dapat mengubah konten atau status.
- Perubahan status tercatat di activity log.
- Data pasien tidak tampil pada halaman publik.

## Manual QA

| Area | Pemeriksaan |
|---|---|
| Mobile | 360 px dan 390 px, portrait |
| Tablet | 768 px dan 1024 px |
| Desktop | 1366 px dan 1440 px |
| Browser | Chrome, Firefox, Safari, Edge versi yang didukung |
| Keyboard | Tab order, focus, Enter/Space, dialog |
| Form | Label, error, loading, sukses, validasi server |
| Konten | Ejaan, tautan, nomor telepon, jadwal, tanggal pembaruan |
| Aksesibilitas | Kontras, alt text, heading, zoom 200% |
| Keamanan | CSRF, XSS, otorisasi, rate limit, konfigurasi produksi |

## Data uji

Gunakan nama, nomor telepon, dan alamat fiktif yang jelas bukan milik pasien sungguhan. Seeder produksi tidak boleh membuat akun admin dengan password default.

## Gate rilis

Rilis ditahan jika ada:
- bug yang menghambat pengajuan atau penanganan permintaan;
- akses data pasien oleh pengguna yang tidak berwenang;
- informasi layanan, jadwal, atau kontak yang belum diverifikasi;
- temuan keamanan kritis/tinggi yang belum ditangani;
- kegagalan backup atau prosedur restore.
