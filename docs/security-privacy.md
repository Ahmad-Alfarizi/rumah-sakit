# Security & Privacy

Website rumah sakit memproses setidaknya nama dan nomor telepon calon pasien. Perlakukan data tersebut sebagai data pribadi dan batasi pemrosesannya. Sebelum produksi, rumah sakit perlu meninjau kewajiban hukum yang berlaku, termasuk UU Perlindungan Data Pribadi dan aturan sektoral kesehatan.

## Kontrol minimum

### Akses
- Panel admin wajib autentikasi.
- Terapkan role/policy pada setiap tindakan, termasuk endpoint.
- Nonaktifkan akun yang tidak lagi digunakan.
- Gunakan password hashing bawaan Laravel; jangan menyimpan password dalam bentuk asli.
- Terapkan MFA untuk akun dengan hak istimewa jika infrastruktur memungkinkan.

### Input dan output
- Validasi semua input di server.
- Escape output secara default.
- Sanitasi HTML kaya sebelum disimpan/ditampilkan; lebih aman gunakan teks biasa jika editor kaya tidak dibutuhkan.
- Batasi panjang, format, dan tipe file upload.
- Lindungi semua form dengan CSRF.
- Gunakan query builder/Eloquent dan hindari SQL mentah yang menggabungkan input pengguna.

### Permintaan janji temu
- Terapkan rate limit dan honeypot atau proteksi spam yang proporsional.
- Jangan mengungkap data permintaan melalui URL atau nomor referensi yang mudah ditebak.
- Halaman sukses hanya menampilkan informasi minimum.
- Batasi catatan bebas; beri instruksi agar pengguna tidak menulis diagnosis atau informasi medis rinci.
- Hindari mengirim data pribadi ke analytics atau log umum.

### Infrastruktur
- HTTPS wajib.
- Simpan secret di environment, bukan repository.
- Matikan `APP_DEBUG` di produksi.
- Atur cookie `Secure`, `HttpOnly`, dan `SameSite`.
- Batasi akses database dan storage.
- Backup terenkripsi; uji pemulihan secara berkala.
- Patch PHP, Laravel, dependency, dan server secara rutin.
- Atur logging, monitoring, dan prosedur respons insiden.

## Privasi pengguna

Sediakan pemberitahuan privasi yang menjelaskan:
- siapa pengelola data;
- data apa yang dikumpulkan;
- tujuan pemrosesan;
- dasar dan/atau persetujuan yang digunakan;
- pihak yang dapat menerima data;
- masa retensi;
- cara menghubungi pengelola untuk permintaan terkait data.

Jangan memasang checkbox persetujuan yang sudah dicentang. Persetujuan bukan pengganti kewajiban untuk menjelaskan tujuan dan dasar pemrosesan.

## Batas data

MVP tidak boleh mengumpulkan rekam medis, diagnosis, foto kondisi pasien, nomor identitas nasional, atau dokumen klinis. Jika kebutuhan tersebut muncul, lakukan penilaian risiko dan desain sistem terpisah dengan kontrol yang sesuai.

## Pemeriksaan sebelum rilis

- [ ] HTTPS dan konfigurasi cookie aktif.
- [ ] Debug dimatikan.
- [ ] Role dan policy diuji.
- [ ] CSRF, XSS, SQL injection, dan upload diuji.
- [ ] Rate limiting aktif pada endpoint publik.
- [ ] Tidak ada secret di repository.
- [ ] Backup dan restore diuji.
- [ ] Retensi dan pemberitahuan privasi disetujui.
- [ ] Kontak penanggung jawab insiden tersedia.
