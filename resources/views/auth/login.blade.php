@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Form masuk">
        <div class="auth-header">
            <h1 class="auth-title">Masuk</h1>
            <p class="auth-subtitle">Masuk ke akun E-Absensi Anda.</p>
        </div>

        <form id="loginForm" action="{{ route('login.store') }}" method="post" novalidate>
            @csrf
            <div class="auth-fields">
                <x-input name="email" label="Email" type="email" placeholder="nama@email.com"
                    autocomplete="email" required />

                <x-input name="password" label="Kata Sandi" type="password" placeholder="Kata sandi"
                    autocomplete="current-password" password-toggle required />
            </div>

            <div class="auth-options">
                <label class="remember-check" for="loginRemember">
                    <input id="loginRemember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                    <span>Ingat saya</span>
                </label>
                <a class="auth-inline-link" href="{{ route('password.request') }}">Lupa sandi?</a>
            </div>

            <button class="btn-solid" type="submit">Masuk</button>
        </form>

        <p class="auth-footer-text">
            Belum punya akun?
            <a class="auth-link" href="{{ route('register') }}">Daftar</a>
        </p>
    </section>
</main>
@endsection