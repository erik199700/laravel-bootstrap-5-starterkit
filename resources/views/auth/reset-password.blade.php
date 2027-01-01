@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Form atur ulang kata sandi">
        <div class="auth-header">
            <h1 class="auth-title">Atur Kata Sandi Baru</h1>
            <p class="auth-subtitle">Buat kata sandi baru untuk akun E-Absensi Anda.</p>
        </div>

        <form id="setPasswordForm" action="{{ route('password.update', ['token' => $token]) }}" method="post" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="auth-fields">
                <x-input name="email" label="Email" type="email" placeholder="nama@email.com"
                    :value="request()->query('email', old('email'))" autocomplete="email" required />

                <x-input name="password" label="Kata Sandi Baru" type="password"
                    placeholder="Minimal 8 karakter" autocomplete="new-password"
                    password-toggle required />

                <x-input name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password"
                    placeholder="Ulangi kata sandi baru" autocomplete="new-password"
                    password-toggle required />
            </div>

            <button class="btn-solid" type="submit">Simpan Kata Sandi</button>
        </form>

        <p class="auth-footer-text">
            <a class="auth-link" href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </p>
    </section>
</main>
@endsection