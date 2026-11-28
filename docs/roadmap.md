# Delivery Roadmap

Urutan kerja disusun berdasarkan ketergantungan, bukan estimasi tanggal. Estimasi baru dibuat setelah tim, kesiapan konten, dan integrasi diketahui.

## Tahap 0 — Klarifikasi
- Tetapkan pemilik produk dari pihak rumah sakit.
- Kumpulkan logo, panduan merek, alamat, kontak, daftar layanan, dokter, dan jam operasional.
- Tentukan alur kerja petugas untuk permintaan janji temu.
- Putuskan hosting, domain, backup, dan penanggung jawab privasi.

**Hasil:** daftar konten terverifikasi, keputusan ruang lingkup, dan alur operasional yang disetujui.

## Tahap 1 — Fondasi
- Buat repository Laravel.
- Konfigurasi environment lokal dan staging.
- Siapkan migration, autentikasi admin, role/policy.
- Buat layout publik dan admin.

**Hasil:** aplikasi dapat dijalankan, login admin aman, dan pipeline pengujian dasar tersedia.

## Tahap 2 — Konten publik
- Bangun halaman profil, layanan, dokter, informasi, kontak, FAQ.
- Buat CMS sederhana untuk admin.
- Tambahkan metadata SEO dasar dan sitemap.

**Hasil:** seluruh informasi utama dapat dikelola dari admin dan tampil responsif.

## Tahap 3 — Janji temu
- Bangun formulir dan validasi.
- Buat nomor referensi dan status.
- Buat daftar serta detail permintaan di admin.
- Tambahkan audit log dan rate limit.
- Uji alur bersama petugas pendaftaran.

**Hasil:** permintaan dapat diterima dan ditangani sesuai SOP.

## Tahap 4 — Hardening dan rilis
- QA lintas perangkat.
- Pemeriksaan keamanan dan aksesibilitas.
- Verifikasi konten oleh rumah sakit.
- Konfigurasi produksi, HTTPS, backup, monitoring.
- Pelatihan admin dan serah terima.

**Hasil:** website siap digunakan dan ada pemilik operasional setelah rilis.

## Risiko utama

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Jadwal dokter sering berubah | Informasi salah di website | Tampilkan waktu pembaruan dan tunjuk admin pemilik data |
| Petugas tidak memantau permintaan | Permintaan tidak ditindaklanjuti | Tetapkan SLA internal dan petugas pengganti |
| Data konten belum lengkap | Halaman kosong atau klaim keliru | Gunakan checklist persetujuan konten |
| Spam pada formulir | Beban kerja petugas | Rate limit, honeypot, pemantauan |
| Integrasi SIMRS belum tersedia | Proses manual | Pertahankan status “permintaan”, jangan klaim booking real-time |
