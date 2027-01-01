@extends('layouts.app')

@section('title', 'Keamanan Akun')
@section('active-page', 'security')

@push('styles')
@vite('resources/css/profile.css')
@endpush

@section('content')
<div class="page-heading">
    <div>
        <h1 class="page-title">Keamanan Akun</h1>
        <p class="page-subtitle">Kelola kata sandi, two-factor authentication, recovery codes, dan sesi Anda.</p>
    </div>
    <div class="heading-date" aria-label="Tanggal hari ini">
        <i class="bi bi-calendar3" aria-hidden="true"></i>
        <span id="currentDate"></span>
    </div>
</div>

<div class="profile-aligned-stack">
    {{-- ===================== Kata Sandi ===================== --}}
    <form id="passwordForm" class="profile-block" aria-label="Ubah kata sandi"
        action="{{ route('profile.security.password') }}" method="post" novalidate>
        @csrf
        @method('PUT')

        <div class="profile-section-head">
            <div>
                <h2 class="profile-section-title">Keamanan &amp; Kata Sandi</h2>
                <p class="profile-section-desc">Masukkan kata sandi saat ini lalu buat kata sandi baru.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <label class="profile-field-label" for="currentPassword">Kata Sandi Saat Ini</label>
                <input class="profile-input{{ $errors->has('current_password') ? ' is-invalid' : '' }}"
                    id="currentPassword" name="current_password" type="password"
                    autocomplete="current-password" placeholder="••••••••">
                <x-form-error name="current_password" class="field-error" />
            </div>
            <div class="col-12 col-sm-6">
                <label class="profile-field-label" for="newPassword">Kata Sandi Baru</label>
                <input class="profile-input{{ $errors->has('password') ? ' is-invalid' : '' }}"
                    id="newPassword" name="password" type="password"
                    autocomplete="new-password" placeholder="Minimal 8 karakter">
                <x-form-error name="password" class="field-error" />
            </div>
            <div class="col-12 col-sm-6">
                <label class="profile-field-label" for="confirmPassword">Konfirmasi Sandi</label>
                <input class="profile-input" id="confirmPassword" name="password_confirmation" type="password"
                    autocomplete="new-password" placeholder="Ulangi sandi baru">
            </div>
        </div>

        <div class="profile-form-actions mt-4">
            <button class="btn-solid" type="submit">
                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                <span>Ubah Kata Sandi</span>
            </button>
        </div>
    </form>

    {{-- ===================== Two-Factor Authentication ===================== --}}
    <section class="profile-block" aria-label="Two-factor authentication">
        <div class="profile-section-head">
            <div>
                <h2 class="profile-section-title">Two-Factor Authentication</h2>
                <p class="profile-section-desc">Wajibkan kode verifikasi tambahan dari aplikasi autentikator saat masuk.</p>
            </div>
        </div>

        @if ($twoFactorConfirmed)
        <div class="two-factor-row">
            <div>
                <h3 class="two-factor-title">Status: Aktif</h3>
                <p class="two-factor-desc">Kode pemulihan tersisa: <strong>{{ count($recoveryCodes) }}</strong></p>
            </div>
        </div>

        <div class="profile-form-actions mt-4" style="flex-wrap: wrap;">
            <form action="{{ route('two-factor.recovery-codes.regenerate') }}" method="post">
                @csrf
                <button class="btn-outline-soft" type="submit">
                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                    <span>Buat Ulang Recovery Codes</span>
                </button>
            </form>
            <form action="{{ route('two-factor.disable') }}" method="post"
                onsubmit="return confirm('Nonaktifkan two-factor authentication?');">
                @csrf
                @method('DELETE')
                <button class="btn-outline-soft" type="submit">
                    <i class="bi bi-x-circle" aria-hidden="true"></i>
                    <span>Nonaktifkan 2FA</span>
                </button>
            </form>
        </div>



        @if (session('recovery_codes_visible') && count($recoveryCodes))
        <div class="auth-notice mt-3" role="status">
            <strong>Simpan kode pemulihan berikut di tempat aman.</strong> Kode tidak akan ditampilkan lagi setelah meninggalkan halaman ini.
            <ul class="mt-2 mb-0" style="columns: 2; font-family: ui-monospace, monospace; list-style: none; padding-left: 0;">
                @foreach ($recoveryCodes as $code)
                <li>{{ $code }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @elseif ($twoFactorEnabled)
        <div class="auth-notice" role="status">
            Pindai kode QR ini dengan aplikasi autentikator Anda, lalu masukkan kode 6 digit untuk konfirmasi.
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-12 col-sm-auto">
                <div id="twoFactorQr" data-uri="{{ $provisioningUri }}" class="p-2 border rounded bg-white" style="width: 200px; height: 200px;"></div>
            </div>
            <div class="col-12 col-sm">
                <p class="two-factor-desc mb-2">Atau masukkan secret berikut secara manual:</p>
                <code class="d-block p-2 border rounded mb-3" style="word-break: break-all;">{{ $twoFactorSecret }}</code>

                @if (session('recovery_codes_visible') && count($recoveryCodes))
                <div class="auth-notice" role="status">
                    <strong>Simpan kode pemulihan berikut di tempat aman.</strong> Kode tidak ditampilkan lagi setelah meninggalkan halaman ini.
                    <ul class="mt-2 mb-0" style="columns: 2; font-family: ui-monospace, monospace; list-style: none; padding-left: 0;">
                        @foreach ($recoveryCodes as $code)
                        <li>{{ $code }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('two-factor.confirm') }}" method="post" novalidate>
                    @csrf
                    <label class="profile-field-label" for="twoFactorConfirmCode">Kode Autentikasi</label>
                    <div class="d-flex gap-2">
                        <input class="profile-input{{ $errors->has('code') ? ' is-invalid' : '' }}" id="twoFactorConfirmCode"
                            name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                            placeholder="000000" autocomplete="one-time-code" required>
                        <button class="btn-solid" type="submit" style="width:auto; margin-top:0;">
                            <span>Konfirmasi</span>
                        </button>
                    </div>
                    <x-form-error name="code" class="field-error" />
                </form>
            </div>
        </div>
        @else
        <div class="two-factor-row">
            <div>
                <h3 class="two-factor-title">Status: Nonaktif</h3>
                <p class="two-factor-desc">Aktifkan untuk menambah lapisan keamanan pada proses login.</p>
            </div>
        </div>
        <div class="profile-form-actions mt-4">
            <form action="{{ route('two-factor.enable') }}" method="post">
                @csrf
                <button class="btn-solid" type="submit" style="width:auto; margin-top:0;">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <span>Aktifkan Two-Factor Authentication</span>
                </button>
            </form>
        </div>
        @endif
    </section>

    {{-- ===================== Session Security ===================== --}}
    <section class="profile-block" aria-label="Keamanan sesi">
        <div class="profile-section-head">
            <div>
                <h2 class="profile-section-title">Sesi &amp; Perangkat</h2>
                <p class="profile-section-desc">Keluar dari semua sesi lain di perangkat berbeda.</p>
            </div>
        </div>

        <div class="profile-meta-list">
            <div class="profile-meta-row">
                <span class="profile-meta-key">Sesi Saat Ini</span>
                <span class="profile-meta-val">{{ request()->ip() }} &middot; {{ now()->translatedFormat('d M Y H:i') }}</span>
            </div>
        </div>

        <form action="{{ route('profile.security.sessions') }}" method="post" class="mt-3"
            onsubmit="return confirm('Keluarkan semua sesi lain?');" novalidate>
            @csrf
            @method('PUT')
            <label class="profile-field-label" for="logoutOtherPassword">Konfirmasi Kata Sandi</label>
            <div class="d-flex gap-2">
                <input class="profile-input{{ $errors->has('password') ? ' is-invalid' : '' }}" id="logoutOtherPassword"
                    name="password" type="password" autocomplete="current-password" placeholder="Kata sandi saat ini">
                <button class="btn-outline-soft" type="submit">
                    <span>Keluarkan Sesi Lain</span>
                </button>
            </div>
            <x-form-error name="password" class="field-error" />
        </form>
    </section>
</div>
@endsection

@push('page-scripts')
@vite('resources/js/profile.js')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    (function() {
        var el = document.getElementById('twoFactorQr');
        if (!el || !window.QRCode) return;
        new window.QRCode(el, {
            text: el.dataset.uri,
            width: 180,
            height: 180
        });
    })();
</script>
@endpush