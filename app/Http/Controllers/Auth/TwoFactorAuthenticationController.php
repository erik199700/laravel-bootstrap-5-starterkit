<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ConfirmTwoFactorAuthentication;
use App\Actions\Auth\DisableTwoFactorAuthentication;
use App\Actions\Auth\EnableTwoFactorAuthentication;
use App\Actions\Auth\GenerateRecoveryCodes;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\TwoFactorService;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TwoFactorAuthenticationController extends Controller
{
    public function __construct(
        protected TwoFactorService $twoFactor,
        protected EnableTwoFactorAuthentication $enable,
        protected ConfirmTwoFactorAuthentication $confirm,
        protected DisableTwoFactorAuthentication $disable,
        protected GenerateRecoveryCodes $regenerateRecoveryCodes,
    ) {}

    /**
     * Aktifkan 2FA: buat secret + recovery codes, tampilkan QR untuk konfirmasi.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasConfirmedTwoFactor()) {
            return back()->with('toast', Toast::info('Two-factor authentication sudah aktif.'));
        }

        $this->enable->execute($user);

        return redirect()->route('profile.security')
            ->with('two_factor_pending', true)
            ->with('toast', Toast::info('Pindai kode QR lalu konfirmasi dengan kode 6 digit.'));
    }

    /**
     * Konfirmasi 2FA dengan kode TOTP dari aplikasi autentikator.
     */
    public function confirm(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Kode autentikasi wajib diisi.',
            'code.digits' => 'Kode autentikasi harus 6 digit.',
        ]);

        if (! $this->confirm->execute($user, (string) $validated['code'])) {
            throw ValidationException::withMessages([
                'code' => 'Kode autentikasi tidak valid.',
            ]);
        }

        return redirect()->route('profile.security')
            ->with('toast', Toast::success('Two-factor authentication berhasil diaktifkan.'));
    }

    /**
     * Nonaktifkan 2FA dan hapus secret + recovery codes.
     */
    public function destroy(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->disable->execute($user);

        return redirect()->route('profile.security')
            ->with('toast', Toast::success('Two-factor authentication berhasil dinonaktifkan.'));
    }

    /**
     * Buat ulang recovery codes (2FA harus sudah dikonfirmasi).
     */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->hasConfirmedTwoFactor()) {
            return redirect()->route('profile.security')
                ->with('toast', Toast::error('Aktifkan two-factor authentication terlebih dahulu.'));
        }

        $this->regenerateRecoveryCodes->execute($user);

        return redirect()->route('profile.security')
            ->with('recovery_codes_visible', true)
            ->with('toast', Toast::success('Kode pemulihan berhasil diperbarui.'));
    }

    /**
     * Tampilkan recovery codes (sekali tampil setelah regenerasi).
     */
    public function showRecoveryCodes(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->hasConfirmedTwoFactor()) {
            return redirect()->route('profile.security')
                ->with('toast', Toast::warning('Two-factor authentication belum aktif.'));
        }

        return redirect()->route('profile.security')
            ->with('recovery_codes_visible', true);
    }
}
