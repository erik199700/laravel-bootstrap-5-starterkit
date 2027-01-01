@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Form daftar">
        <div class="auth-header">
            <h1 class="auth-title">Buat Akun</h1>
            <p class="auth-subtitle">Daftar untuk mulai menggunakan E-Absensi.</p>
        </div>

        <form id="registerForm" action="{{ route('register.store') }}" method="post" novalidate>
            @csrf
            <div class="auth-fields">
                <x-input name="name" label="Nama Lengkap" placeholder="Nama lengkap"
                    autocomplete="name" required />

                <x-input name="email" label="Email" type="email" placeholder="nama@email.com"
                    autocomplete="email" required />

                <x-input name="password" label="Kata Sandi" type="password"
                    placeholder="Minimal 8 karakter" autocomplete="new-password"
                    password-toggle required />

                <x-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password"
                    placeholder="Ulangi kata sandi" autocomplete="new-password"
                    password-toggle required />
            </div>

            <button class="btn-solid" type="submit">Daftar</button>
        </form>

        <p class="auth-footer-text">
            Sudah punya akun?
            <a class="auth-link" href="{{ route('login') }}">Masuk</a>
        </p>
    </section>
</main>
@endsection