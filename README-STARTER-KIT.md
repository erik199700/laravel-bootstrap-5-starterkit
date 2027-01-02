# Qi-start — Manual Authentication Starter Kit (Laravel 13)

Sistem autentikasi **manual, modular, dan aman** untuk Laravel 13 — **tanpa** `laravel/fortify`.
Laravel Fortify hanya dipakai sebagai referensi arsitektur; implementasi memakai layanan bawaan Laravel
(`Auth`, `Hash`, password broker, `RateLimiter`, `Notification`, `Session`, `Encryption`, middleware, signed URL).
Frontend memakai **Bootstrap 5.3.3 + Blade + Vite** dari template HTML yang dimiliki.

Panduan penggunaan dan tangkapan layar tersedia di [docs/panduan-aplikasi.md](docs/panduan-aplikasi.md).

## Fitur

| #   | Fitur                            | Implementasi                                                                                                |
| --- | -------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| 1   | Registration                     | `RegisteredUserController`, `RegisterRequest`, `RegisterUser`                                               |
| 2   | Login                            | `AuthenticatedSessionController`, `LoginRequest`, `AuthenticateUser`                                        |
| 3   | Logout                           | `AuthenticatedSessionController@destroy` (invalidate session, regenerate token, hapus remember token)       |
| 4   | Forgot Password                  | `PasswordResetLinkController`, `ForgotPasswordRequest`, `ForgotPassword`                                    |
| 5   | Reset Password                   | `NewPasswordController`, `ResetPasswordRequest`, `ResetUserPassword`                                        |
| 6   | Email Verification               | `EmailVerificationController`, `EmailVerificationNotificationController`, `User implements MustVerifyEmail` |
| 7   | Password Confirmation            | `ConfirmablePasswordController`, `ConfirmPasswordRequest`, middleware `password.confirm`                    |
| 8   | Authentication Rate Limiting     | Named limiter `login` (+ limiter `LoginRequest`), `password-reset`, `two-factor`                            |
| 9   | Two-Factor Authentication (TOTP) | `TwoFactorAuthenticationController`, `TwoFactorChallengeController`, `TwoFactorService` (manual RFC 6238)   |
| 10  | Recovery Codes                   | `GenerateRecoveryCodes`, `TwoFactorService@consumeRecoveryCode`                                             |
| 11  | Account Security Settings        | `Profile\ProfileController`, `Profile\SecurityController`                                                   |
| 12  | Session Security                 | `auth.session` middleware, `Auth::logoutOtherDevices`                                                       |
| 13  | Global Toast Notification        | `components/toast.blade.php` + `App\Support\Toast`                                                          |

## Arsitektur Singkat

### Struktur folder

```
app/
├── Actions/Auth/        RegisterUser, AuthenticateUser, ForgotPassword, ResetUserPassword,
│                        EnableTwoFactorAuthentication, ConfirmTwoFactorAuthentication,
│                        DisableTwoFactorAuthentication, GenerateRecoveryCodes, UpdateUserPassword
├── Services/Auth/       TwoFactorService (TOTP RFC 6238 + base32 + recovery codes)
├── Support/             Toast (kontrak flash), Auth/PasswordResetFeedback
├── Http/
│   ├── Controllers/
│   │   ├── Auth/        RegisteredUserController, AuthenticatedSessionController,
│   │   │                PasswordResetLinkController, NewPasswordController,
│   │   │                EmailVerificationController, EmailVerificationNotificationController,
│   │   │                ConfirmablePasswordController, TwoFactorAuthenticationController,
│   │   │                TwoFactorChallengeController
│   │   ├── Dashboard/   DashboardController (invokable)
│   │   └── Profile/     ProfileController, SecurityController
│   └── Requests/Auth/   RegisterRequest, LoginRequest, ForgotPasswordRequest, ResetPasswordRequest,
│                        ConfirmPasswordRequest, VerifyTwoFactorCodeRequest
│                        Requests/Profile/ UpdateProfileRequest, UpdatePasswordRequest
resources/views/
├── layouts/             app.blade.php, auth.blade.php, partials/{head,scripts,navbar,sidebar}
├── components/          toast, input, button, form-error
├── auth/                login, register, forgot-password, reset-password,
│                        verify-email, confirm-password, two-factor-challenge
├── dashboard/index.blade.php
└── profile/             index.blade.php, security.blade.php
routes/
├── web.php              /, dashboard
└── auth.php             route autentikasi, profile, dan account security
database/migrations/     2026_12_18_000001_add_two_factor_columns_to_users_table.php
tests/Feature/Auth/      AuthenticationTest, ToastTest, RegistrationTest, PasswordResetTest,
                         LoginSessionTest, EmailVerificationTest, PasswordConfirmationTest,
                         RateLimitingTest, TwoFactorAuthenticationTest, SecuritySettingsTest
```

### Alur login

1. `GET /login` → `AuthenticatedSessionController@create` (middleware `guest`).
2. `POST /login` → `LoginRequest` (`throttle:login` named limiter 5/menit per email+IP).
3. `AuthenticateUser` → `Auth::attempt()`. Gagal → buat `ValidationException`, catat kegagalan.
4. Sukses → `session()->regenerate()`.
5. Jika 2FA terkonfirmasi → `Auth::logout()`, simpan `login.id`/`login.remember`, redirect `/two-factor-challenge`.
6. Jika tidak → redirect `intended(/dashboard)` + flash `Toast::success()`.

### Alur 2FA

- **Enable**: `POST /user/two-factor-authentication` (perlu `password.confirm`) → buat secret base32 + 8 recovery codes (dienkripsi, cast `encrypted` / `encrypted:array`) → tampilkan QR provisioning di `profile.security`.
- **Confirm**: `POST /user/confirmed-two-factor-authentication` dengan kode 6 digit → set `two_factor_confirmed_at`.
- **Challenge**: `POST /two-factor-challenge` → verifikasi TOTP (window ±1 × 30 detik) atau recovery code (one-time consume) → login penuh.
- **Disable**: `DELETE /user/two-factor-authentication` → hapus secret + recovery codes + confirmed_at.

### Global Toast

Semua controller mengirim pesan lewat `App\Support\Toast`:

```php
use App\Support\Toast;

return redirect()->route('dashboard')->with('toast', Toast::success('Login berhasil.'));
return back()->with('toast', Toast::error('Kata sandi salah.'));
return back()->with('toast', Toast::warning('...'));
return back()->with('toast', Toast::info('...'));
```

`resources/views/components/toast.blade.php` (di-include oleh `layouts.app` dan `layouts.auth`):

- Membaca `session('toast')` dan validation error `$errors` (jika ada → satu toast error gabungan, autohide mati).
- Merender Bootstrap 5 Toast (`data-autohide`, `data-delay`), escape Blade (anti-XSS), fallback JS bila `bootstrap.bundle.min.js` belum termuat.
- Flash hanya tampil sekali (hilang setelah refresh).

### Database (ERD ringkas)

- `users` — `id, name, email(unique), email_verified_at, password, two_factor_secret(text, encrypted), two_factor_recovery_codes(text, encrypted:array), two_factor_confirmed_at, remember_token, timestamps`
- `password_reset_tokens` — `email(pk), token, created_at` (bawaan Laravel)
- `sessions` — `id(pk), user_id(index), ip_address, user_agent, payload, last_activity(index)` (driver database)

> Kolom 2FA ditambahkan lewat migration baru `2026_12_18_000001_add_two_factor_columns_to_users_table.php` (tidak mengubah migration awal).

## Setup

```bash
composer install
npm install
cp .env.example .env        # jika belum ada .env
php artisan key:generate
php artisan migrate
npm run build               # atau: npm run dev
php artisan serve
```

Konfigurasi `.env` penting:

```env
APP_URL=http://localhost:8000   # sesuaikan dengan lokasi proyek (XAMPP: http://localhost/Qi-start)
SESSION_DRIVER=database         # atau file; database direkomendasikan untuk session security
MAIL_MAILER=log                 # dev; gunakan SMTP agar email verifikasi/reset terkirim
```

> **Catatan XAMPP**: MySQL harus berjalan dan database (default `qitartdb`) harus ada sebelum `php artisan migrate`.

## Testing

```bash
php artisan test            # Jalankan suite Pest
vendor/bin/pint --dirty --format agent
```

Cakupan test: registrasi, login/logout (remember me, regenerasi session), reset password,
verifikasi email (signed URL, hash salah, ID lintas user, kirim ulang), konfirmasi password
(middleware + timeout), rate limiting (login per email+IP, lupa sandi, 2FA), 2FA TOTP
(enable/confirm/disable, secret terenkripsi, challenge, kode kedaluwarsa), recovery codes
(one-time, regenerasi, terenkripsi), pengaturan profil & keamanan, session security, dan
global toast (semua tipe, validation error, XSS escaping, tidak dobel setelah refresh).

## Keamanan — Catatan Implementasi

- **Password**: `Hash::make` + cast `'hashed'`; reset memakai broker Laravel (`Password::broker()->reset`), reset `remember_token`.
- **Session**: `session()->regenerate()` saat login, `invalidate()` + `regenerateToken()` saat logout, middleware `auth.session` untuk invalidasi sesi.
- **Rate limiting berlapis**: named limiter di route (`throttle:login`, `throttle:password-reset`, `throttle:two-factor`, `throttle:6,1` untuk verifikasi) + limiter internal `LoginRequest` (5 gagal / 60 detik, kunci `email+IP`).
- **Anti user enumeration**: forgot-password tidak memakai `exists:users,email`, pesan status selalu netral; login salah selalu pesan sama (`Email atau kata sandi tidak sesuai.`).
- **2FA secret**: dienkripsi (cast `encrypted`), recovery codes `encrypted:array`; `hidden` array model mencakup keduanya. TOTP memakai `hash_equals` (constant-time), window ±1 periode.
- **Recovery code**: one-time consume, perbandingan case-insensitive + `hash_equals`.
- **Verifikasi email**: signed URL + `throttle:6,1`, cek hash & ID pemilik; ganti email → reset `email_verified_at` + kirim ulang notifikasi.
- **Password confirm**: middleware `password.confirm` (timeout `auth.password_timeout`, default 3 jam) melindungi perubahan 2FA dan logout sesi lain. Perubahan kata sandi memverifikasi kata sandi saat ini melalui `current_password`.
- **XSS**: semua output Blade `{{ }}` (escape otomatis), termasuk pesan toast.
- **Endpoint sensitif** dilindungi autentikasi dan validasi kata sandi yang sesuai: pengaturan 2FA dan logout sesi lain menggunakan konfirmasi terbaru; perubahan kata sandi memerlukan kata sandi saat ini.

## Referensi

- Laravel 13: [Authentication](https://laravel.com/docs/13.x/authentication), [Passwords](https://laravel.com/docs/13.x/passwords), [Verification](https://laravel.com/docs/13.x/verification), [Rate Limiting](https://laravel.com/docs/13.x/rate-limiting)
- Fortify (referensi arsitektur): [github.com/laravel/fortify](https://github.com/laravel/fortify)
