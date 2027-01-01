@extends('layouts.auth')

@section('title', 'Verifikasi 2FA')

@section('content')
<main class="auth-main">
    <section class="auth-card" aria-label="Verifikasi dua faktor">
        <div class="auth-header">
            <h1 class="auth-title">Verifikasi 2FA</h1>
            <p class="auth-subtitle">Masukkan kode 6 digit dari aplikasi autentikator Anda.</p>
        </div>

        <form id="twoFactorForm" action="{{ route('two-factor.challenge.store') }}" method="post" novalidate>
            @csrf
            <div class="auth-fields">
                <div>
                    <label class="form-field-label" for="otpCode">
                        Kode Autentikasi <span class="form-required" aria-hidden="true">*</span>
                    </label>
                    <input class="form-control-clean otp-input{{ $errors->has('code') ? ' is-invalid' : '' }}"
                        id="otpCode" name="code" type="text"
                        inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                        placeholder="000000" autocomplete="one-time-code">
                    <x-form-error name="code" class="field-error" />
                </div>

                <div id="recoveryField">
                    <label class="form-field-label" for="recoveryCode">
                        Kode Pemulihan <span class="form-required" aria-hidden="true">*</span>
                    </label>
                    <input class="form-control-clean{{ $errors->has('recovery_code') ? ' is-invalid' : '' }}"
                        id="recoveryCode" name="recovery_code" type="text"
                        value="{{ old('recovery_code') }}"
                        placeholder="XXXX-XXXX" autocomplete="off">
                    <x-form-error name="recovery_code" class="field-error" />
                </div>
            </div>

            <div class="auth-meta-row">
                <span>Kode berlaku 30 detik</span>
                <button class="resend-btn" id="toggleRecoveryBtn" type="button"
                    data-using-recovery="{{ old('recovery_code') !== null ? 'true' : 'false' }}">
                    Gunakan kode pemulihan
                </button>
            </div>

            <button class="btn-solid" type="submit">Verifikasi</button>
        </form>

        <p class="auth-footer-text">
            <a class="auth-link" href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </p>
    </section>
</main>
@endsection

@push('page-scripts')
<script>
    (() => {
        const toggle = document.getElementById('toggleRecoveryBtn');
        const codeField = document.getElementById('otpCode')?.closest('div');
        const recoveryField = document.getElementById('recoveryField');
        const recoveryInput = document.getElementById('recoveryCode');
        if (!toggle || !codeField || !recoveryField || !recoveryInput) return;

        let usingRecovery = toggle.dataset.usingRecovery === 'true';

        const sync = () => {
            codeField.hidden = usingRecovery;
            recoveryField.hidden = !usingRecovery;
            recoveryInput.disabled = !usingRecovery;
            toggle.textContent = usingRecovery ?
                'Gunakan kode autentikator' :
                'Gunakan kode pemulihan';
        };

        toggle.addEventListener('click', () => {
            usingRecovery = !usingRecovery;
            sync();
        });

        sync();
    })();
</script>
@endpush