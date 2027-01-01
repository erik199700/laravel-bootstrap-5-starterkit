@extends('layouts.auth')

@section('title', 'Konfirmasi Kata Sandi')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Konfirmasi kata sandi">
        <div class="auth-icon-badge" aria-hidden="true">
            <i class="bi bi-shield-lock"></i>
        </div>
        <div class="auth-header">
            <h1 class="auth-title">Konfirmasi Kata Sandi</h1>
            <p class="auth-subtitle">Ini area aman. Masukkan kata sandi Anda untuk melanjutkan.</p>
        </div>

        <form id="confirmPasswordForm" action="{{ route('password.confirm.store') }}" method="post" novalidate>
            @csrf
            <x-input name="password" label="Kata Sandi" type="password" placeholder="Kata sandi"
                autocomplete="current-password" password-toggle required />

            <div class="auth-meta-row">
                <a class="auth-inline-link" href="{{ route('password.request') }}">Lupa sandi?</a>
            </div>

            <button class="btn-solid" type="submit">Konfirmasi</button>
        </form>
    </section>
</main>
@endsection