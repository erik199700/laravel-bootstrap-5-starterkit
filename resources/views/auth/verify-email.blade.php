@extends('layouts.auth')

@section('title', 'Verifikasi Email')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Verifikasi alamat email">
        <div class="auth-icon-badge" aria-hidden="true">
            <i class="bi bi-envelope-check"></i>
        </div>
        <div class="auth-header">
            <h1 class="auth-title">Verifikasi Email</h1>
            <p class="auth-subtitle">
                Kami telah mengirim tautan verifikasi ke alamat email Anda
                ({{ auth()->user()->email }}). Silakan periksa kotak masuk atau folder spam.
            </p>
        </div>

        <div class="auth-actions-stack">
            <form id="resendVerificationForm" action="{{ route('verification.send') }}" method="post">
                @csrf
                <button class="btn-solid" type="submit">Kirim Ulang Email Verifikasi</button>
            </form>

            <form id="logoutVerificationForm" action="{{ route('logout') }}" method="post">
                @csrf
                <button class="btn-outline-soft" type="submit">Keluar</button>
            </form>
        </div>
    </section>
</main>
@endsection