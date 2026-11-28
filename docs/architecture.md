# Architecture

## Prinsip

Gunakan Laravel dengan pola MVC dan pemisahan tanggung jawab yang cukup untuk proyek skala kecil-menengah. Hindari membuat microservices atau lapisan abstraksi tambahan sebelum ada kebutuhan nyata.

## Komponen

- **Browser:** halaman publik dan panel admin.
- **Laravel:** routing, controller, validation, authorization, service layer untuk alur janji temu, dan rendering Blade.
- **MySQL:** data konten, akun, permintaan, serta audit.
- **Storage:** file gambar yang telah diperiksa; file privat tidak diletakkan di direktori publik.
- **Web server:** Nginx/Apache + PHP-FPM + HTTPS.

## Struktur direktori yang disarankan

```text
app/
  Http/
    Controllers/
      Public/
      Admin/
    Requests/
    Middleware/
  Models/
  Policies/
  Services/
  Notifications/
database/
  migrations/
  seeders/
resources/
  views/
    layouts/
    components/
    public/
    admin/
  css/
  js/
routes/
  web.php
tests/
  Feature/
  Unit/
```

## Batas modul

- **Content:** halaman statis, berita, layanan, dokter.
- **Appointment:** validasi, pembuatan referensi, status, pencarian, audit.
- **Identity & Access:** autentikasi admin, role, policy.
- **Presentation:** Blade layouts dan komponen UI.

## Routing konseptual

Publik:
- `GET /`
- `GET /profil`
- `GET /layanan`
- `GET /layanan/{slug}`
- `GET /dokter`
- `GET /dokter/{slug}`
- `GET /informasi`
- `GET /informasi/{slug}`
- `GET /kontak`
- `GET /janji-temu`
- `POST /janji-temu`

Admin (di balik middleware autentikasi dan otorisasi):
- `GET /admin`
- resource routes untuk layanan, dokter, berita, dan halaman
- `GET /admin/janji-temu`
- `GET /admin/janji-temu/{appointment}`
- `PATCH /admin/janji-temu/{appointment}/status`

## Pola implementasi

- Form request class untuk validasi input.
- Policy untuk akses objek dan tindakan.
- Service class untuk pembuatan referensi dan perubahan status yang perlu transaksi.
- Eloquent relationship untuk relasi.
- Blade escaping default; gunakan `{!! !!}` hanya untuk HTML tepercaya yang telah disanitasi.
- Gunakan pagination untuk daftar admin.
- Simpan waktu dalam UTC atau strategi waktu yang konsisten; tampilkan dalam zona waktu rumah sakit.

## Keputusan yang perlu dikonfirmasi

1. Apakah rumah sakit hanya satu lokasi atau memiliki beberapa cabang?
2. Apakah jadwal dokter berasal dari admin website atau sistem lain?
3. Apakah permintaan janji temu perlu disinkronkan ke SIMRS?
4. Apakah admin memakai role terpisah (editor konten, petugas pendaftaran, superadmin)?
5. Infrastruktur hosting dan kebijakan backup apa yang berlaku?

Jangan mengimplementasikan integrasi eksternal sebelum pemilik sistem, dokumentasi API, akses sandbox, dan prosedur kegagalannya tersedia.
