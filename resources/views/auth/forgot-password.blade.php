@extends('layouts.auth')
@section('title', 'Lupa Kata Sandi')
@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Form lupa kata sandi">
        <div class="auth-header">
            <h1 class="auth-title">Lupa Kata Sandi</h1>
            <p class="auth-subtitle">Masukkan email untuk mendapatkan tautan reset kata sandi.</p>
        </div>
        <form id="forgotPasswordForm" action="{{ route('password.email') }}" method="post" novalidate>
            @csrf
            <div class="auth-fields">
                <x-input name="email" label="Email" type="email" placeholder="nama@email.com"
                    autocomplete="email" required />
            </div>

            <div class="auth-options">
                <a class="auth-inline-link" href="{{ route('login') }}">Kembali ke Masuk</a>
            </div>

            <button class="btn-solid" type="submit">Kirim Tautan</button>
        </form>
    </section>
</main>
@endsection