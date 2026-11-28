# Design Specification

## Arah desain

Website harus terasa tenang, jelas, dan dapat dipercaya. Prioritas desain adalah keterbacaan, akses cepat ke informasi penting, dan konsistensi. Hindari tampilan seperti landing page promosi: jangan memakai gradien berlebihan, animasi dekoratif, angka statistik tanpa sumber, atau klaim medis yang tidak disahkan.

## Identitas visual

Nilai awal berikut adalah token desain, bukan identitas merek final. Sesuaikan setelah logo dan panduan merek rumah sakit tersedia.

### Warna

| Token | Nilai | Penggunaan |
|---|---|---|
| `--color-primary` | `#145A66` | Tombol utama, tautan aktif, elemen identitas |
| `--color-primary-dark` | `#0D414A` | Hover dan teks pada latar terang |
| `--color-accent` | `#D7A64A` | Aksen seperlunya, bukan untuk teks kecil |
| `--color-text` | `#243238` | Teks utama |
| `--color-muted` | `#64747A` | Keterangan dan metadata |
| `--color-surface` | `#FFFFFF` | Kartu dan panel |
| `--color-page` | `#F4F7F7` | Latar halaman |
| `--color-border` | `#DCE5E5` | Garis pemisah |
| `--color-danger` | `#B42318` | Error dan peringatan |

Pastikan kontras teks memenuhi WCAG 2.2 AA. Warna bukan satu-satunya penanda status; sertakan label teks.

### Tipografi

- Gunakan font sistem atau satu keluarga sans-serif yang mudah dibaca.
- Body: 16 px dengan line-height sekitar 1.5–1.65.
- Teks bantuan: jangan lebih kecil dari 14 px.
- Heading dibuat bertingkat dan tidak terlalu rapat.
- Batasi panjang baris isi sekitar 65–80 karakter untuk kenyamanan baca.

### Spasi dan bentuk

- Gunakan skala 4/8 px.
- Kontainer desktop: maksimum sekitar 1160 px.
- Radius kartu: 8–12 px; radius tombol: 6–8 px.
- Bayangan ringan hanya untuk memisahkan lapisan, bukan dekorasi.
- Area klik kontrol minimal 44 × 44 px jika memungkinkan.

## Struktur navigasi

Navigasi utama:
1. Beranda
2. Profil
3. Layanan
4. Dokter
5. Informasi
6. Kontak

Tombol tindakan utama: **Buat Janji Temu**. Tampilkan nomor telepon rumah sakit dengan jelas. Pada layar kecil, navigasi berubah menjadi menu yang dapat diakses keyboard dan pembaca layar.

## Peta halaman

### Beranda
Urutan konten:
1. Header: logo, navigasi, nomor telepon, tombol janji temu.
2. Hero: satu judul informatif, satu kalimat penjelas, dua tindakan (lihat layanan dan hubungi rumah sakit).
3. Akses cepat: IGD, jadwal dokter, layanan, lokasi — hanya jika datanya telah diverifikasi.
4. Layanan unggulan: maksimal 3–4 item yang benar-benar tersedia.
5. Dokter: beberapa profil pilihan dengan tautan ke daftar lengkap.
6. Informasi/pengumuman terbaru.
7. Panel lokasi dan kontak.
8. Footer: alamat, telepon, tautan penting, jam layanan, kebijakan privasi.

Hero tidak boleh memuat klaim seperti “terbaik”, “nomor satu”, atau “paling lengkap” tanpa bukti dan persetujuan.

### Daftar layanan
- Judul dan pengantar singkat.
- Pencarian/filter hanya jika jumlah layanan cukup banyak.
- Kartu layanan: nama, ringkasan, tautan detail.
- Detail layanan: cakupan, lokasi/unit, jam layanan, persyaratan administratif, kontak. Hindari memberikan saran diagnosis.

### Daftar dokter
- Filter spesialisasi bila diperlukan.
- Kartu dokter: nama, spesialisasi, foto resmi (opsional), jadwal informasi.
- Cantumkan waktu pembaruan jadwal dan pernyataan bahwa jadwal dapat berubah.
- Jangan tampilkan gelar atau sertifikasi yang belum diverifikasi.

### Formulir janji temu
- Tampilkan langkah dan estimasi proses secara jujur.
- Kelompokkan identitas kontak, pilihan layanan, dan waktu.
- Label selalu terlihat; placeholder bukan pengganti label.
- Tampilkan ringkasan kesalahan dekat field terkait.
- Persetujuan privasi harus spesifik untuk pemrosesan permintaan, tidak dicentang sebelumnya.
- Tampilkan pemberitahuan bahwa pengiriman formulir belum mengonfirmasi jadwal.

### Admin
- Layout sederhana dengan sidebar: Dashboard, Janji Temu, Layanan, Dokter, Berita, Halaman, Pengguna.
- Tabel mendukung pencarian, filter, pagination, dan status teks.
- Aksi berisiko (hapus, ubah status final) meminta konfirmasi.
- Hindari menampilkan nomor telepon lengkap pada daftar jika tidak dibutuhkan.

## Komponen UI

- `Header`, `Footer`, `Breadcrumbs`
- `PrimaryButton`, `SecondaryButton`, `TextLink`
- `ServiceCard`, `DoctorCard`, `NewsCard`
- `StatusBadge` dengan label teks
- `FormField`, `SelectField`, `DateField`, `FormError`
- `EmptyState`, `LoadingState`, `ErrorState`
- `AdminTable`, `Pagination`, `ConfirmDialog`

Setiap komponen harus memiliki state normal, hover, focus-visible, disabled, dan error sesuai kebutuhan.

## Responsivitas

- Mobile: 360–767 px; satu kolom, navigasi ringkas, tombol lebar penuh bila tepat.
- Tablet: 768–1023 px; dua kolom untuk daftar yang sesuai.
- Desktop: 1024 px ke atas; kontainer terpusat dan grid 2–3 kolom.
- Jangan mengandalkan hover untuk mengungkap informasi penting.
- Hindari layout bergeser saat gambar dimuat; tetapkan rasio/aspek gambar.

## Aksesibilitas

- HTML semantik (`header`, `nav`, `main`, `section`, `footer`).
- Semua kontrol dapat digunakan dengan keyboard.
- Focus indicator terlihat.
- Gambar informatif memiliki alt; gambar dekoratif memakai alt kosong.
- Heading tidak melompat tingkat tanpa alasan.
- Form punya label, instruksi, dan pesan error yang dapat dibaca screen reader.
- Hormati `prefers-reduced-motion`.
- Uji kontras dan zoom hingga 200%.

## Konten dan foto

Gunakan foto rumah sakit, fasilitas, dan tenaga medis yang memang dimiliki atau telah mendapat izin. Jangan memakai foto pasien tanpa persetujuan yang sesuai. Jika foto belum tersedia, gunakan blok warna atau ilustrasi netral; jangan mengarang fasilitas maupun tenaga medis.
