@extends('layouts.app')

@section('title', 'Profil')
@section('active-page', 'profile')

@push('styles')
@vite('resources/css/profile.css')
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1 class="page-title">Profil Pengguna</h1>
        <p class="page-subtitle">Kelola informasi akun dan identitas Anda.</p>
    </div>
    <div class="heading-date" aria-label="Tanggal hari ini">
        <i class="bi bi-calendar3" aria-hidden="true"></i>
        <span id="currentDate"></span>
    </div>
</div>

<section class="profile-header-plain" aria-label="Ringkasan profil">
    <div class="profile-header-main">
        <div class="profile-hero-avatar" id="profileHeroAvatar" aria-hidden="true">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="profile-hero-name" id="profileHeroName">{{ $user->name }}</h2>
            <div class="profile-hero-meta">
                <span><i class="bi bi-envelope me-1" aria-hidden="true"></i>{{ $user->email }}</span>
                <span>
                    <i class="bi bi-shield-check me-1" aria-hidden="true"></i>
                    {{ $user->hasVerifiedEmail() ? 'Email terverifikasi' : 'Email belum terverifikasi' }}
                </span>
                <span class="status-badge"><span class="status-dot" aria-hidden="true"></span>Aktif</span>
            </div>
        </div>
    </div>
</section>

<div class="profile-aligned-stack">
    <form id="profileForm" class="d-flex flex-column gap-4" action="{{ route('profile.update') }}" method="post" novalidate>
        @csrf
        @method('PATCH')

        <section class="profile-block" aria-label="Informasi dasar profil">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Informasi Akun</h2>
                    <p class="profile-section-desc">Perbarui nama tampilan dan alamat email Anda.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <label class="profile-field-label" for="fullName">Nama Lengkap</label>
                    <input class="profile-input{{ $errors->has('name') ? ' is-invalid' : '' }}" id="fullName" name="name"
                        type="text" value="{{ old('name', $user->name) }}" required>
                    <x-form-error name="name" class="field-error" />
                </div>
                <div class="col-12 col-sm-6">
                    <label class="profile-field-label" for="email">Email</label>
                    <input class="profile-input{{ $errors->has('email') ? ' is-invalid' : '' }}" id="email" name="email"
                        type="email" value="{{ old('email', $user->email) }}" required>
                    <x-form-error name="email" class="field-error" />
                </div>
            </div>
        </section>

        <div class="profile-form-actions">
            <button class="btn-solid" type="submit">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>

    <section class="profile-block" aria-label="Status akun">
        <div class="profile-section-head">
            <div>
                <h2 class="profile-section-title">Status &amp; Keamanan</h2>
                <p class="profile-section-desc">Ringkasan keamanan akun Anda saat ini.</p>
            </div>
        </div>

        <div class="profile-meta-list">
            <div class="profile-meta-row">
                <span class="profile-meta-key">Status Email</span>
                <span class="profile-meta-val">{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum terverifikasi' }}</span>
            </div>
            <div class="profile-meta-row">
                <span class="profile-meta-key">Two-Factor Authentication</span>
                <span class="profile-meta-val">{{ $user->hasConfirmedTwoFactor() ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <div class="profile-meta-row">
                <span class="profile-meta-key">Kata Sandi</span>
                <a class="auth-inline-link" href="{{ route('profile.security') }}">Kelola di halaman keamanan</a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('page-scripts')
@vite('resources/js/profile.js')
@endpush