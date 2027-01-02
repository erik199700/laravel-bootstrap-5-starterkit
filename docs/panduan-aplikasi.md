# Panduan Qi-start

Qi-start adalah aplikasi autentikasi berbasis Laravel dengan antarmuka berbahasa Indonesia. Panduan ini mencakup penggunaan akun, fitur keamanan, dan cara menjalankan aplikasi secara lokal.

## Tangkapan layar

Tangkapan layar diambil dari aplikasi lokal. Halaman yang memerlukan akun tidak ditampilkan agar tidak membagikan data akun.

### Masuk

![Halaman masuk Qi-start](screenshots/masuk.png)

### Pendaftaran

![Halaman pendaftaran Qi-start](screenshots/daftar.png)

### Lupa kata sandi

![Halaman lupa kata sandi Qi-start](screenshots/lupa-kata-sandi.png)

## Menggunakan aplikasi

### Membuat akun dan masuk

1. Buka halaman **Daftar**, isi nama, email, kata sandi, dan konfirmasi kata sandi.
2. Buka tautan verifikasi yang dikirim ke email. Akun perlu diverifikasi sebelum halaman dashboard dan profil dapat digunakan.
3. Masuk memakai email dan kata sandi. Jika autentikasi dua faktor (2FA) aktif, masukkan kode dari aplikasi autentikator setelah langkah masuk.
4. Pilih **Ingat saya** hanya pada perangkat pribadi.

### Lupa kata sandi

1. Pilih **Lupa sandi?** dari halaman masuk.
2. Masukkan email akun dan kirim permintaan tautan reset.
3. Buka tautan reset dari email, lalu tetapkan kata sandi baru.

Respons permintaan reset dibuat netral agar tidak mengungkap apakah suatu alamat email terdaftar.

### Profil dan keamanan akun

Halaman **Profil** dan **Keamanan Akun** tersedia untuk akun yang sudah masuk dan terverifikasi.

- **Profil:** perbarui nama dan email. Perubahan email memerlukan verifikasi ulang.
- **Kata sandi:** isi kata sandi saat ini, kata sandi baru, dan konfirmasinya. Pemeriksaan kata sandi saat ini dilakukan pada formulir ini.
- **2FA:** aktifkan 2FA, pindai QR dengan aplikasi autentikator, lalu konfirmasi menggunakan kode enam digit.
- **Recovery codes:** simpan kode pemulihan di tempat aman. Kode hanya ditampilkan setelah dibuat atau diperbarui; simpan sebelum meninggalkan halaman.
- **Sesi lain:** tindakan untuk mengeluarkan sesi pada perangkat lain memerlukan konfirmasi kata sandi.

Pengaktifan, penonaktifan, dan perubahan pengaturan 2FA dilindungi konfirmasi kata sandi terbaru. Jika diminta, masukkan kembali kata sandi melalui halaman konfirmasi.

### Dashboard

Dashboard hanya dapat dibuka setelah masuk dan verifikasi email. Statistik yang terlihat saat ini merupakan data contoh statis, bukan ringkasan yang diambil dari data kehadiran atau database.

## Menjalankan secara lokal

Prasyarat: PHP sesuai batas versi di `composer.json`, Composer, Node.js/npm, dan database yang dikonfigurasi untuk aplikasi.

Dari PowerShell pada direktori proyek:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka alamat lokal yang ditampilkan Artisan (secara default `http://127.0.0.1:8000`).

### Email lokal dan produksi

Untuk pengembangan, `MAIL_MAILER=log` menulis notifikasi ke log aplikasi, bukan mengirim email sungguhan. Gunakan mailer/SMTP yang valid agar verifikasi email dan reset kata sandi dapat diterima pengguna.

Sebelum deployment:

- set `APP_ENV=production` dan `APP_DEBUG=false`;
- gunakan HTTPS dan konfigurasi cookie/session yang aman;
- siapkan mailer produksi;
- simpan rahasia di environment/secret manager, bukan di Git;
- jalankan migrasi dan build aset sesuai proses deployment.

## Pengujian dan kode

```powershell
php artisan test
vendor/bin/pint --dirty --format agent
npm run build
```

Lihat [README proyek](../README.md) untuk ringkasan arsitektur dan implementasi autentikasi.
