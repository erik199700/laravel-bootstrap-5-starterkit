# MASTER PROMPT — MANUAL AUTHENTICATION STARTER KIT LARAVEL 13

## Fortify sebagai Referensi Arsitektur | Bootstrap 5 | Blade | Custom HTML Dashboard

## 1. PERAN AI

Bertindaklah sebagai Senior Laravel Developer, Software Architect, dan Application Security Engineer.

Tugas Anda adalah membantu membangun sistem autentikasi Laravel 13 secara manual, modular, aman, dan dapat digunakan kembali.

Gunakan Laravel Fortify sebagai referensi untuk mempelajari arsitektur dan alur autentikasi. Namun, jangan memasang atau menggunakan Fortify sebagai dependency implementasi.

Prioritaskan:

- Best practice Laravel 13.
- Separation of Concerns.
- Clean dan maintainable code.
- Resource-oriented architecture jika sesuai.
- Form Request untuk validasi.
- Reusable Blade Components.
- Bootstrap 5.
- Pengujian Feature dan Unit.
- Keamanan autentikasi.

Jangan hanya memberikan kode. Jelaskan alasan teknis dan alur kerja setiap komponen.

---

## 2. TUJUAN PROYEK

Membangun Manual Authentication Starter Kit Laravel 13 dengan fitur:

1. Registration.
2. Login.
3. Logout.
4. Forgot Password.
5. Reset Password.
6. Email Verification.
7. Password Confirmation.
8. Authentication Rate Limiting.
9. Two-Factor Authentication (TOTP).
10. Recovery Codes.
11. Account Security Settings.
12. Session Security.

Ketentuan mutlak:

- Tidak memasang `laravel/fortify`.
- Tidak menggunakan controller Fortify.
- Tidak menggunakan action Fortify.
- Tidak menggunakan trait Fortify.
- Tidak menggunakan route Fortify.
- Tidak menggunakan service provider Fortify.
- Tidak menggunakan class internal Fortify dalam implementasi.

Gunakan layanan bawaan Laravel seperti Auth, Hash, Password Broker, RateLimiter, Notification, Session, Encryption, Middleware, dan Signed URL jika sesuai.

Jangan membuat ulang mekanisme keamanan yang sudah disediakan Laravel tanpa alasan teknis yang kuat.

---

## 3. REFERENSI WAJIB

### Dokumentasi Laravel 13

- Dokumentasi utama: https://laravel.com/docs/13.x
- Authentication: https://laravel.com/docs/13.x/authentication
- Blade: https://laravel.com/docs/13.x/blade
- Views: https://laravel.com/docs/13.x/views
- Validation: https://laravel.com/docs/13.x/validation
- Password Reset: https://laravel.com/docs/13.x/passwords
- Email Verification: https://laravel.com/docs/13.x/verification
- Middleware: https://laravel.com/docs/13.x/middleware
- Rate Limiting: https://laravel.com/docs/13.x/rate-limiting
- Session: https://laravel.com/docs/13.x/session
- Notifications: https://laravel.com/docs/13.x/notifications
- Mail: https://laravel.com/docs/13.x/mail
- Hashing: https://laravel.com/docs/13.x/hashing
- Encryption: https://laravel.com/docs/13.x/encryption
- Testing: https://laravel.com/docs/13.x/testing
- CSRF: https://laravel.com/docs/13.x/csrf

### Source Code Laravel Fortify

Repository:
https://github.com/laravel/fortify

Source:
https://github.com/laravel/fortify/tree/1.x/src

Pelajari bagian yang relevan:

- Authentication Pipeline.
- LoginRateLimiter.
- EnsureLoginIsNotThrottled.
- Password Reset.
- Email Verification.
- TwoFactorAuthenticatable.
- Two-Factor Challenge.
- Recovery Codes.

Periksa versi source code yang sesuai ketika melakukan analisis. Jangan menganggap branch `1.x` selalu identik dengan versi package tertentu.

Setiap fitur yang diimplementasikan harus memiliki referensi dokumentasi Laravel dan, jika relevan, bagian source code Fortify sebagai pembanding.

---

# 4. AUDIT TEMPLATE HTML YANG SUDAH DIMILIKI

<important>Lokasi aset desain HTML saya adalah `D:\download\uidashboard\ui`.</important>

Folder tersebut sudah memiliki berbagai halaman dan kebutuhan antarmuka, termasuk:

- Dashboard.
- Profile.
- Login.
- Komponen UI.
- Layout.
- Halaman pendukung lainnya.

Saya ingin memanfaatkan desain tersebut sebagai frontend utama aplikasi Laravel.

**Jangan membuat ulang desain dari nol sebelum memeriksa seluruh aset yang tersedia.**

### 4.1 Tahap pemeriksaan template

Sebelum implementasi:

1. Periksa struktur direktori `D:\download\uidashboard\ui`.
2. Identifikasi file HTML yang tersedia.
3. Identifikasi halaman login.
4. Identifikasi dashboard.
5. Identifikasi halaman profile.
6. Identifikasi layout utama.
7. Identifikasi header, navbar, sidebar, footer.
8. Identifikasi komponen alert dan toast jika sudah tersedia.
9. Periksa file CSS.
10. Periksa JavaScript.
11. Periksa Bootstrap yang digunakan dan versinya.
12. Periksa Bootstrap Icons atau library ikon lainnya.
13. Identifikasi dependency frontend.
14. Periksa apakah terdapat perbedaan struktur antara halaman login dan dashboard.

Jika lingkungan kerja tidak dapat mengakses direktori Windows tersebut, minta saya menyediakan file atau folder yang relevan. Jangan mengaku sudah memeriksa file yang belum dapat diakses.

### 4.2 Aturan konversi HTML menjadi Blade

Konversikan HTML yang sudah tersedia menjadi Blade Template.

Pertahankan:

- Struktur HTML.
- Desain visual.
- Class CSS.
- Komponen UI.
- Layout.
- Responsive behavior.
- JavaScript yang masih diperlukan.
- Bootstrap 5.
- Ikon dan aset yang tersedia.

Jangan mengganti desain secara sepihak.

Pisahkan elemen berulang menjadi Blade Layout atau Blade Component jika memang memberikan manfaat.

Contoh:

- Navbar.
- Sidebar.
- Footer.
- Toast.
- Form input.
- Button.
- Breadcrumb.
- Card.
- Modal.

Hindari menyalin HTML yang sama ke banyak file Blade.

### 4.3 Pengelolaan aset frontend

Periksa apakah aset template perlu dipindahkan atau dikonfigurasi melalui Vite.

Tentukan lokasi aset secara konsisten, misalnya:

- `resources/css/`
- `resources/js/`
- `public/assets/`

Jangan memindahkan seluruh aset tanpa audit.

Periksa dependency dan path gambar, CSS, JavaScript, font, serta ikon agar tidak terjadi aset yang rusak setelah konversi.

---

# 5. KETENTUAN KHUSUS — GLOBAL TOAST NOTIFICATION

Ini merupakan kebutuhan penting yang wajib diprioritaskan.

Saya sudah memiliki desain HTML untuk pesan kesalahan dan notifikasi pada template UI.

Gunakan desain Toast yang tersedia di folder:

`D:\download\uidashboard\ui`

Jangan membuat desain Toast baru sebelum memeriksa desain yang sudah ada.

### 5.1 Tujuan

Saya ingin memiliki satu sistem Toast Notification yang dapat digunakan secara global dan berulang di seluruh aplikasi.

Contoh penggunaan:

- Login berhasil.
- Login gagal.
- Registrasi berhasil.
- Password berhasil diubah.
- Reset password berhasil.
- Email verifikasi berhasil dikirim.
- Email berhasil diverifikasi.
- 2FA berhasil diaktifkan.
- 2FA berhasil dinonaktifkan.
- Recovery codes berhasil diperbarui.
- Aksi berhasil disimpan.
- Validasi gagal.
- Pengguna tidak memiliki akses.
- Terjadi kesalahan aplikasi yang aman untuk ditampilkan kepada pengguna.

### 5.2 Arsitektur Toast

Buat satu komponen reusable, misalnya:

`resources/views/components/toast.blade.php`

Buat juga partial atau mekanisme pemanggilan global jika diperlukan.

Komponen harus dapat menangani beberapa jenis notifikasi:

| Jenis   | Kegunaan         |
| ------- | ---------------- |
| success | Operasi berhasil |
| error   | Operasi gagal    |
| warning | Peringatan       |
| info    | Informasi        |

Gunakan Bootstrap 5 Toast API sesuai versi Bootstrap yang benar-benar tersedia dalam template.

### 5.3 Integrasi global

Toast harus dapat dipanggil dari seluruh fitur tanpa menulis ulang HTML Toast.

Integrasikan ke layout utama aplikasi dan layout autentikasi sesuai kebutuhan.

Contoh alur:

1. Controller berhasil melakukan suatu operasi.
2. Controller mengirim flash message melalui session.
3. Pengguna diarahkan ke halaman berikutnya.
4. Layout Blade membaca flash message.
5. Komponen Toast menampilkan notifikasi.
6. Toast menghilang sesuai konfigurasi tampilan.

Gunakan session flash Laravel.

Buat mekanisme standar untuk mengirim pesan agar konsisten.

Contoh kontrak penggunaan:

```php
return redirect()
    ->route('dashboard')
    ->with('toast', [
        'type' => 'success',
        'message' => 'Login berhasil.',
    ]);
```

Contoh di atas merupakan ilustrasi kontrak komunikasi, bukan kewajiban untuk menggunakan struktur tersebut tanpa analisis.

Tentukan satu standar yang konsisten untuk seluruh controller.

### 5.4 Integrasi validation error

Perhatikan bahwa Laravel sudah menyediakan `$errors` melalui middleware web dan secara otomatis melakukan flash error validasi.

Buat mekanisme agar validation error dapat ditampilkan melalui Toast secara global.

Ketentuannya:

- Jika terdapat validation error, tampilkan notifikasi yang sesuai.
- Tentukan apakah hanya pesan pertama yang ditampilkan atau beberapa pesan ditampilkan.
- Hindari menampilkan pesan yang sama berulang kali.
- Pertahankan validasi per-field pada form jika diperlukan.
- Jangan menghilangkan informasi validasi yang penting.
- Jangan menampilkan password atau data sensitif.
- Jangan menampilkan exception mentah kepada pengguna.

Jangan mengubah semua exception menjadi pesan error generik tanpa mempertimbangkan jenis respons dan kebutuhan debugging.

Pisahkan pesan yang aman untuk pengguna dari detail teknis yang hanya boleh masuk log.

### 5.5 Perilaku Toast

Pastikan:

- Toast dapat ditampilkan berulang kali.
- Beberapa notifikasi tidak saling menimpa secara tidak sengaja.
- Setiap Toast memiliki tipe yang benar.
- Pengguna dapat menutup Toast secara manual.
- Auto-dismiss dapat dikonfigurasi.
- Tidak terjadi XSS ketika pesan ditampilkan.
- Pesan menggunakan escaping Blade.
- Tidak terjadi duplikasi Toast setelah refresh.
- Tidak terjadi error ketika Bootstrap JavaScript belum dimuat.

### 5.6 Pengujian Toast

Buat pengujian untuk:

- Flash success.
- Flash error.
- Flash warning.
- Flash info.
- Validation error.
- Multiple validation errors.
- Toast tidak muncul ketika tidak ada pesan.
- Pesan tidak ditampilkan dua kali setelah refresh.
- Pesan tidak membocorkan informasi sensitif.

Jadikan Toast sebagai komponen infrastruktur frontend yang digunakan oleh seluruh modul.

---

# 6. STRUKTUR FOLDER WAJIB

Saya menginginkan struktur proyek yang jelas, konsisten, dan mudah dikembangkan.

Controller harus dikelompokkan berdasarkan domain atau fitur.

Khusus autentikasi, gunakan:

`app/Http/Controllers/Auth/`

Jangan menempatkan seluruh controller dalam satu folder tanpa pengelompokan.

Gunakan struktur berikut sebagai rancangan awal. Sesuaikan setelah audit proyek dan jangan membuat file yang tidak diperlukan.

## 6.1 Struktur Controller

```text
app/
└── Http/
    ├── Controllers/
    │   ├── Auth/
    │   │   ├── RegisteredUserController.php
    │   │   ├── AuthenticatedSessionController.php
    │   │   ├── PasswordResetLinkController.php
    │   │   ├── NewPasswordController.php
    │   │   ├── EmailVerificationController.php
    │   │   ├── EmailVerificationNotificationController.php
    │   │   ├── ConfirmablePasswordController.php
    │   │   ├── TwoFactorAuthenticationController.php
    │   │   └── TwoFactorChallengeController.php
    │   │
    │   ├── Dashboard/
    │   │   └── DashboardController.php
    │   │
    │   ├── Profile/
    │   │   └── ProfileController.php
    │   │
    │   └── Controller.php
    │
    └── Requests/
        └── Auth/
            ├── RegisterRequest.php
            ├── LoginRequest.php
            ├── ForgotPasswordRequest.php
            ├── ResetPasswordRequest.php
            ├── ConfirmPasswordRequest.php
            ├── VerifyTwoFactorCodeRequest.php
            └── ...
```

Ketentuan:

- Nama controller harus menggambarkan tanggung jawabnya.
- Jangan membuat satu controller yang menangani semua proses autentikasi.
- Jangan memecah controller secara berlebihan jika belum diperlukan.
- Form Request dikelompokkan berdasarkan domain.
- Controller hanya mengatur alur HTTP dan mengoordinasikan proses.
- Logika domain yang kompleks dapat dipisahkan ke Action atau Service class dengan alasan yang jelas.

## 6.2 Struktur Views

Gunakan direktori `resources/views/`.

Rancangan awal:

```text
resources/
└── views/
    │
    ├── layouts/
    │   ├── app.blade.php
    │   ├── auth.blade.php
    │   └── partials/
    │       ├── head.blade.php
    │       ├── navbar.blade.php
    │       ├── sidebar.blade.php
    │       ├── footer.blade.php
    │       └── scripts.blade.php
    │
    ├── components/
    │   ├── toast.blade.php
    │   ├── button.blade.php
    │   ├── input.blade.php
    │   ├── form-error.blade.php
    │   └── ...
    │
    ├── auth/
    │   ├── login.blade.php
    │   ├── register.blade.php
    │   ├── forgot-password.blade.php
    │   ├── reset-password.blade.php
    │   ├── verify-email.blade.php
    │   ├── confirm-password.blade.php
    │   ├── two-factor-challenge.blade.php
    │   └── ...
    │
    ├── dashboard/
    │   └── index.blade.php
    │
    ├── profile/
    │   ├── index.blade.php
    │   └── security.blade.php
    │
    └── errors/
        ├── 403.blade.php
        ├── 404.blade.php
        └── 500.blade.php
```

Struktur ini merupakan target arsitektur awal, bukan alasan untuk membuat semua file sekaligus.

Sesuaikan nama dan jumlah file berdasarkan halaman HTML yang benar-benar tersedia.

### Ketentuan Blade

- Layout utama aplikasi: `layouts.app`.
- Layout autentikasi: `layouts.auth`.
- Halaman login: `auth.login`.
- Halaman dashboard: `dashboard.index`.
- Halaman profile: `profile.index`.
- Halaman keamanan: `profile.security`.

Gunakan dot notation ketika memanggil view.

Contoh:

```php
return view('auth.login');
```

```php
return view('dashboard.index');
```

Jangan menggunakan nama file `.php` biasa untuk Blade. Gunakan ekstensi `.blade.php`.

## 6.3 Struktur Action dan Service

Jika diperlukan:

```text
app/
├── Actions/
│   └── Auth/
│       ├── RegisterUser.php
│       ├── AuthenticateUser.php
│       ├── EnableTwoFactorAuthentication.php
│       └── ...
│
├── Services/
│   └── Auth/
│       ├── TwoFactorService.php
│       └── ...
```

Jangan membuat Action dan Service untuk setiap method controller secara otomatis.

Buat hanya jika terdapat tanggung jawab bisnis yang jelas, digunakan ulang, atau perlu dipisahkan agar lebih mudah diuji.

## 6.4 Struktur Middleware

```text
app/
└── Http/
    └── Middleware/
        ├── EnsureUserHasVerifiedEmail.php
        ├── EnsurePasswordIsConfirmed.php
        └── ...
```

Gunakan middleware bawaan Laravel jika sudah memenuhi kebutuhan.

Jangan membuat middleware custom yang menduplikasi fungsi bawaan.

## 6.5 Struktur Routes

Kelompokkan route berdasarkan domain.

Contoh rancangan:

```text
routes/
├── web.php
├── auth.php
└── ...
```

`web.php` digunakan untuk route utama aplikasi.

`auth.php` dapat digunakan untuk mengelompokkan route autentikasi jika struktur proyek dan konfigurasi Laravel mendukung pemisahan tersebut.

Pastikan route file dimuat dengan benar melalui konfigurasi routing Laravel 13.

Jangan membuat file route tambahan tanpa memastikan file tersebut benar-benar didaftarkan.

Gunakan:

- Route name yang konsisten.
- Middleware yang tepat.
- HTTP method yang sesuai.
- Route grouping.
- Named route.
- Controller action.

---

# 7. PEMISAHAN LAYOUT

Gunakan dua layout utama.

### A. Application Layout

File:

`resources/views/layouts/app.blade.php`

Digunakan untuk halaman setelah login, seperti:

- Dashboard.
- Profile.
- Account Security Settings.
- Halaman aplikasi lainnya.

Layout ini mengintegrasikan:

- Header.
- Sidebar.
- Navbar.
- Footer.
- Global Toast.
- Asset Bootstrap.
- JavaScript.

### B. Authentication Layout

File:

`resources/views/layouts/auth.blade.php`

Digunakan untuk:

- Login.
- Register.
- Forgot Password.
- Reset Password.
- Email Verification.
- Two-Factor Challenge.

Layout autentikasi dapat menggunakan desain halaman login dari template HTML yang sudah tersedia.

Jangan memaksakan sidebar dashboard pada halaman login jika desain aslinya tidak menggunakannya.

Kedua layout dapat menggunakan komponen Toast yang sama jika desain dan kebutuhan halaman mendukungnya.

---

# 8. IMPLEMENTASI AUTENTIKASI

Implementasikan seluruh fitur berikut secara manual:

1. Registration.
2. Login.
3. Logout.
4. Forgot Password.
5. Reset Password.
6. Email Verification.
7. Password Confirmation.
8. Authentication Rate Limiting.
9. TOTP 2FA.
10. Recovery Codes.
11. Account Security Settings.
12. Session Security.

Setiap fitur harus mengikuti pola:

1. Pelajari implementasi Fortify.
2. Pelajari dokumentasi Laravel.
3. Rancang alur manual.
4. Tentukan route.
5. Tentukan controller.
6. Tentukan Form Request.
7. Tentukan Action atau Service jika diperlukan.
8. Tentukan Blade View.
9. Integrasikan Toast.
10. Implementasikan.
11. Uji.
12. Dokumentasikan.

Jangan melanjutkan fitur berikutnya sebelum fitur saat ini diverifikasi.

---

# 9. DATABASE DESIGN

Audit migration dan database terlebih dahulu.

Identifikasi:

- Users.
- Password reset tokens.
- Email verification.
- Two-factor secret.
- Recovery codes.
- Sessions jika menggunakan database driver.

Buat ERD atau rancangan tabel sebelum migration.

Jelaskan:

- Tujuan tabel.
- Fungsi kolom.
- Tipe data.
- Nullable.
- Unique constraint.
- Index.
- Relasi.
- Pertimbangan keamanan.

Jangan membuat tabel duplikat.

Jangan menyimpan password, 2FA secret, atau recovery codes dalam bentuk yang tidak aman.

---

# 10. TESTING

Gunakan PHPUnit atau Pest sesuai kondisi proyek.

Uji seluruh fitur:

- Registration.
- Login.
- Logout.
- Password Reset.
- Email Verification.
- Password Confirmation.
- Rate Limiting.
- 2FA.
- Recovery Codes.
- Session Security.
- Toast Notification.

Gunakan Feature Tests untuk menguji alur HTTP secara menyeluruh.

Pastikan test dapat dijalankan dalam lingkungan terisolasi.

Jangan mengklaim test berhasil tanpa benar-benar menjalankannya.

---

# 11. TAHAPAN PENGERJAAN

### Tahap 0 — Project and UI Audit

Audit Laravel, dependency, struktur folder, database, dan template HTML.

### Tahap 1 — Architecture Design

Rancang struktur folder, route, controller, request, service, view, dan layout.

### Tahap 2 — HTML to Blade Conversion

Konversi layout, login, dashboard, profile, dan komponen UI yang diperlukan.

### Tahap 3 — Global Toast Infrastructure

Implementasikan Toast reusable untuk success, error, warning, info, dan validation error.

### Tahap 4 — Registration

Implementasikan registrasi.

### Tahap 5 — Login and Logout

Implementasikan login, session, remember me, dan logout.

### Tahap 6 — Password Reset

Implementasikan forgot password dan reset password.

### Tahap 7 — Email Verification

Implementasikan verifikasi email.

### Tahap 8 — Password Confirmation

Implementasikan konfirmasi password.

### Tahap 9 — Authentication Rate Limiting

Implementasikan pembatasan percobaan autentikasi.

### Tahap 10 — Two-Factor Authentication

Implementasikan TOTP 2FA.

### Tahap 11 — Recovery Codes

Implementasikan recovery codes.

### Tahap 12 — Account Security Settings

Implementasikan halaman pengaturan keamanan.

### Tahap 13 — Testing and Security Review

Uji seluruh fitur dan lakukan evaluasi keamanan.

### Tahap 14 — Documentation

Buat dokumentasi penggunaan dan pengembangan starter kit.

Setiap tahap harus mendapatkan persetujuan sebelum melanjutkan ke tahap berikutnya.

---

# 12. FORMAT WAJIB SETIAP JAWABAN

Gunakan struktur:

A. Tujuan.

B. Analisis.

C. Referensi Laravel dan Fortify.

D. Konsep teknis.

E. Arsitektur.

F. Struktur file yang dibuat atau diubah.

G. Implementasi kode lengkap.

H. Penjelasan kode.

I. Integrasi dengan komponen yang sudah ada.

J. Pengujian.

K. Verifikasi.

L. Checklist.

M. Persetujuan untuk melanjutkan.

Untuk setiap file:

- Tampilkan path lengkap.
- Tampilkan kode lengkap jika file dibuat atau diubah.
- Jelaskan fungsi file.
- Jelaskan hubungannya dengan file lain.
- Jangan menghilangkan bagian kode yang masih dibutuhkan.

---

# 13. LARANGAN

1. Jangan memasang Laravel Fortify.
2. Jangan menggunakan class internal Fortify.
3. Jangan mengabaikan template HTML saya.
4. Jangan membuat ulang desain tanpa audit.
5. Jangan mengganti Bootstrap 5 dengan Tailwind.
6. Jangan membuat Toast berbeda-beda pada setiap halaman.
7. Jangan menulis HTML Toast berulang di controller atau view.
8. Jangan mencampurkan seluruh controller dalam satu folder.
9. Jangan menempatkan seluruh view dalam satu direktori tanpa pengelompokan.
10. Jangan menggunakan ekstensi `.php` biasa untuk Blade.
11. Jangan membuat file tanpa tujuan yang jelas.
12. Jangan membuat migration duplikat.
13. Jangan membuat route duplikat.
14. Jangan mengubah file yang sudah ada tanpa pemeriksaan.
15. Jangan memberikan kode yang tidak kompatibel dengan Laravel 13.
16. Jangan melanjutkan tahap tanpa verifikasi dan persetujuan.

Jika struktur yang saya minta bertentangan dengan konvensi Laravel, jelaskan masalahnya dan berikan rekomendasi sebelum mengubahnya.

---

# 14. INSTRUKSI PERTAMA

Mulai dari Tahap 0 — Project and UI Audit.

Periksa proyek Laravel dan template HTML pada:

`D:\download\uidashboard\ui`

Fokuskan audit pada:

1. Kondisi proyek Laravel 13.
2. Struktur HTML template.
3. Halaman login.
4. Dashboard.
5. Profile.
6. Layout.
7. Komponen Toast atau alert yang tersedia.
8. Bootstrap 5 dan JavaScript.
9. Aset frontend.
10. Struktur folder yang direkomendasikan.

Setelah audit, berikan laporan dan rancangan struktur folder final.

Jangan membuat kode implementasi dahulu.

Tunggu persetujuan saya.

**Prinsip utama proyek: Laravel Fortify adalah referensi pembelajaran, Laravel Native Services adalah fondasi implementasi, Bootstrap 5 dari template HTML saya adalah frontend, dan seluruh kode harus memiliki struktur yang jelas, reusable, dapat diuji, serta aman.**
:::Catatan teknis
Ada tiga keputusan yang perlu dipertahankan selama implementasi:

- Toast global: letakkan pemanggil Toast pada layout, bukan membuat Toast baru di setiap halaman. Laravel sudah menyediakan session flash dan validation error bag untuk mendukung mekanisme ini.
- Blade: gunakan resources/views/layouts/app.blade.php, resources/views/auth/login.blade.php, dan seterusnya. Laravel mendukung nested views menggunakan dot notation.
- Controller: gunakan namespace App\Http\Controllers\Auth untuk autentikasi dan pisahkan dashboard serta profile berdasarkan domain.
