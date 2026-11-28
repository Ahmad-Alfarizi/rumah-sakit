# MVP — Website Rumah Sakit

## Tujuan MVP

Merilis website resmi yang menyelesaikan kebutuhan informasi paling sering dan menyediakan alur permintaan janji temu yang dapat ditangani oleh petugas. MVP sengaja tidak mencakup fungsi klinis atau integrasi yang belum memiliki pemilik proses.

## Fitur untuk rilis pertama

### 1. Halaman publik

- Beranda: pengenalan rumah sakit, akses cepat ke layanan, dokter, lokasi, dan kontak.
- Profil: sejarah singkat, visi/misi, fasilitas, dan informasi legal yang telah disetujui.
- Layanan: daftar layanan dan detail tiap layanan.
- Dokter: profil ringkas, spesialisasi, dan jadwal yang telah diverifikasi.
- Berita/pengumuman: daftar dan detail artikel.
- Kontak dan lokasi: alamat, nomor telepon, jam operasional, peta atau tautan peta.
- FAQ: pertanyaan administratif umum.
- Kebijakan privasi dan informasi penggunaan website.

### 2. Permintaan janji temu

Formulir minimum:
- Nama pasien.
- Nomor telepon yang dapat dihubungi.
- Layanan atau poli yang dituju.
- Dokter pilihan (opsional, hanya dari daftar aktif).
- Tanggal dan rentang waktu yang diinginkan.
- Catatan administratif singkat (opsional; jangan meminta diagnosis atau detail rekam medis).

Alur:
1. Pengunjung mengirim formulir.
2. Server memvalidasi dan menyimpan permintaan dengan status `pending`.
3. Website menampilkan nomor referensi dan penjelasan bahwa jadwal belum terkonfirmasi.
4. Petugas meninjau permintaan melalui admin.
5. Petugas menghubungi pasien melalui nomor yang diberikan dan memperbarui status menjadi `confirmed`, `rejected`, atau `completed`.
6. Perubahan status dicatat dalam log aktivitas.

Formulir harus menyatakan bahwa permintaan ini bukan untuk kondisi gawat darurat. Tampilkan nomor darurat/IGD resmi rumah sakit yang telah diverifikasi.

### 3. Area admin

- Login dan logout.
- Dashboard ringkas: jumlah permintaan baru dan konten terbaru.
- CRUD layanan.
- CRUD dokter dan jadwal informasi.
- CRUD berita/pengumuman.
- CRUD halaman statis.
- Daftar, detail, pencarian, dan filter permintaan janji temu.
- Ubah status permintaan.
- Manajemen akun admin oleh pengguna dengan hak yang sesuai.

## Tidak masuk MVP

- Akun pasien dan riwayat kunjungan.
- Pembayaran dan invoice.
- Chat konsultasi dokter.
- Rekam medis dan unggah dokumen klinis.
- Pengingat WhatsApp/SMS otomatis.
- Integrasi kalender atau SIMRS.
- Multi-cabang dengan aturan jadwal berbeda.

## Kriteria penerimaan

### Website publik
- Semua halaman utama dapat dibuka tanpa login.
- Navigasi dan konten tetap terbaca pada lebar 360 px.
- Informasi kontak konsisten di header/footer atau area kontak.
- Konten tidak menampilkan data contoh atau placeholder pada produksi.
- Tautan telepon menggunakan `tel:` dan tautan email menggunakan `mailto:` jika tersedia.

### Janji temu
- Field wajib divalidasi di browser dan server.
- Tanggal lampau ditolak.
- Pengiriman ganda dikurangi dengan proteksi idempotensi/rate limit dan tombol submit yang dinonaktifkan saat proses berlangsung.
- Data tersimpan dengan status awal `pending`.
- Pengunjung menerima referensi, bukan klaim bahwa jadwal telah berhasil dibooking.
- Data pasien tidak muncul pada halaman publik atau URL.

### Admin
- Halaman admin memerlukan autentikasi.
- Admin hanya dapat mengakses tindakan sesuai perannya.
- Perubahan status dan konten tercatat.
- Validasi dan otorisasi dilakukan di server, bukan hanya menyembunyikan tombol.

## Definisi selesai (MVP)

MVP dianggap siap rilis jika seluruh kriteria penerimaan lulus, konten telah disetujui rumah sakit, backup dan pemulihan diuji, HTTPS aktif, serta petugas yang akan menangani permintaan telah mendapat pelatihan singkat.
