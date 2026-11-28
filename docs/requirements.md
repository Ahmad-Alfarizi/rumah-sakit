# Requirements

## Functional requirements

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Pengunjung dapat melihat profil dan informasi kontak rumah sakit | Must |
| FR-02 | Pengunjung dapat menelusuri layanan dan detailnya | Must |
| FR-03 | Pengunjung dapat melihat profil dokter dan jadwal informasi | Must |
| FR-04 | Pengunjung dapat membaca berita/pengumuman | Should |
| FR-05 | Pengunjung dapat mengirim permintaan janji temu | Must |
| FR-06 | Sistem menghasilkan nomor referensi permintaan | Must |
| FR-07 | Admin dapat login dan logout | Must |
| FR-08 | Admin berwenang dapat mengelola konten | Must |
| FR-09 | Petugas dapat meninjau dan mengubah status permintaan | Must |
| FR-10 | Sistem mencatat aktivitas admin penting | Must |
| FR-11 | Admin dapat mencari dan memfilter permintaan | Should |
| FR-12 | Pengunjung dapat menemukan FAQ | Could |

## Non-functional requirements

- **Keamanan:** validasi server-side, CSRF protection, output escaping, password hashing, rate limiting, otorisasi per tindakan.
- **Privasi:** hanya kumpulkan data yang diperlukan; tetapkan tujuan, retensi, akses, dan prosedur penghapusan.
- **Kinerja:** optimalkan gambar, pagination, caching konten publik, dan query database.
- **Ketersediaan:** target operasional disepakati dengan pengelola hosting; siapkan pemantauan dan backup.
- **Kompatibilitas:** versi terbaru dan satu versi sebelumnya dari browser utama desktop/mobile.
- **Aksesibilitas:** target WCAG 2.2 AA untuk alur utama.
- **Pemeliharaan:** gunakan migration, seeder data non-produksi, logging terstruktur, dan dokumentasi konfigurasi.
- **Bahasa:** Bahasa Indonesia sebagai bahasa awal; konten harus dapat diperbarui tanpa deploy kode.

## Aturan bisnis

- Permintaan janji temu tidak sama dengan booking terkonfirmasi.
- Jadwal yang tampil di website merupakan informasi dan dapat berubah.
- Status awal permintaan adalah `pending`.
- Hanya petugas/admin berwenang yang dapat mengubah status.
- Nomor referensi tidak boleh mengandung informasi pribadi.
- Permintaan yang berisi kondisi darurat tidak diproses sebagai janji temu; halaman formulir harus mengarahkan pengguna ke kanal IGD resmi.
