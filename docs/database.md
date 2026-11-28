# Database Design

Rancangan awal untuk MySQL. Tipe dan indeks final perlu disesuaikan dengan versi Laravel serta volume data.

## Entitas inti

### `users`
Akun internal admin/petugas.
- `id`
- `name`
- `email` (unique)
- `password`
- `role` (mis. `super_admin`, `content_admin`, `registration_staff`)
- `is_active`
- `email_verified_at` (nullable, bila dipakai)
- timestamps

Akun publik/pasien tidak dibuat pada MVP.

### `services`
- `id`
- `name`
- `slug` (unique)
- `summary`
- `description`
- `location_text` (nullable)
- `operating_hours` (nullable; format terstruktur perlu ditetapkan)
- `is_published`
- `sort_order`
- timestamps, soft deletes

### `doctors`
- `id`
- `name`
- `slug` (unique)
- `specialty`
- `profile` (nullable)
- `photo_path` (nullable)
- `is_published`
- timestamps, soft deletes

### `doctor_schedules`
- `id`
- `doctor_id` (FK)
- `service_id` (nullable FK)
- `day_of_week`
- `start_time`
- `end_time`
- `schedule_note` (nullable)
- `valid_from` (nullable)
- `valid_until` (nullable)
- timestamps

Jadwal di sini adalah informasi publik, bukan mesin reservasi slot real-time. Definisikan aturan bentrok dan tanggal pengecualian sebelum membuat booking otomatis.

### `news`
- `id`
- `title`
- `slug` (unique)
- `excerpt` (nullable)
- `body`
- `cover_path` (nullable)
- `status` (`draft`, `published`, `archived`)
- `published_at` (nullable)
- `author_id` (FK users)
- timestamps, soft deletes

### `pages`
- `id`
- `title`
- `slug` (unique)
- `body`
- `status`
- `updated_by` (FK users)
- timestamps

### `appointments`
- `id`
- `reference_code` (unique, acak dan tidak berurutan)
- `patient_name`
- `phone`
- `service_id` (FK)
- `doctor_id` (nullable FK)
- `requested_date`
- `requested_period` (mis. pagi/siang/sore; definisi bisnis perlu disetujui)
- `administrative_note` (nullable, dibatasi panjangnya)
- `status` (`pending`, `confirmed`, `rejected`, `completed`, `cancelled`)
- `handled_by` (nullable FK users)
- `handled_at` (nullable)
- timestamps

Jangan menyimpan diagnosis, hasil pemeriksaan, NIK, atau data klinis dalam tabel permintaan ini.

### `activity_logs`
- `id`
- `user_id` (nullable FK users)
- `action`
- `subject_type`
- `subject_id`
- `metadata` (JSON terbatas, tanpa data pasien yang tidak diperlukan)
- `ip_hash` (nullable, jika kebijakan privasi mengizinkan)
- `created_at`

## Relasi

- `doctor_schedules.doctor_id` → `doctors.id` (many-to-one)
- `doctor_schedules.service_id` → `services.id` (many-to-one, opsional)
- `appointments.service_id` → `services.id`
- `appointments.doctor_id` → `doctors.id` (opsional)
- `appointments.handled_by` → `users.id` (opsional)
- `news.author_id` → `users.id`
- `pages.updated_by` → `users.id`

## Indeks dan constraint

- Unique: `users.email`, semua `slug`, `appointments.reference_code`.
- Index: `appointments(status, requested_date)`, `appointments(created_at)`, `news(status, published_at)`.
- Foreign key dengan aturan delete yang disengaja; jangan cascade-delete riwayat permintaan pasien.
- Gunakan transaksi saat perubahan status dan pencatatan audit harus berhasil bersama.
- Pertimbangkan enkripsi field sensitif di tingkat aplikasi dan masking pada tampilan admin setelah threat model ditinjau.

## Retensi

Tetapkan masa simpan permintaan janji temu dan audit bersama penanggung jawab rumah sakit serta fungsi kepatuhan. Jangan menghapus atau menyimpan data tanpa kebijakan tertulis.
