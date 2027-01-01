<?php

namespace App\Http\Controllers\Profile;

use App\Actions\Auth\UpdateUserPassword;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Services\Auth\TwoFactorService;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function __construct(
        protected TwoFactorService $twoFactor,
        protected UpdateUserPassword $updatePassword,
    ) {}

    /**
     * Tampilkan pengaturan keamanan akun.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $secret = $this->twoFactor->secret($user);

        return view('profile.security', [
            'user' => $user,
            'twoFactorEnabled' => $user->hasTwoFactorEnabled(),
            'twoFactorConfirmed' => $user->hasConfirmedTwoFactor(),
            'twoFactorSecret' => $secret,
            'provisioningUri' => $secret ? $this->twoFactor->provisioningUri($user, $secret) : null,
            'recoveryCodes' => $user->recoveryCodes(),
        ]);
    }

    /**
     * Perbarui kata sandi dari halaman keamanan.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->updatePassword->execute($request->user(), $request->validated('password'));

        Auth::logoutOtherDevices($request->validated('password'));

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->route('profile.security')
            ->with('toast', Toast::success('Kata sandi berhasil diubah.'));
    }

    /**
     * Keluar dari semua sesi lain (session security).
     */
    public function logoutOtherSessions(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
            'password.current_password' => 'Kata sandi tidak sesuai.',
        ]);

        Auth::logoutOtherDevices($request->input('password'));

        return redirect()->route('profile.security')
            ->with('toast', Toast::success('Semua sesi lain telah dikeluarkan.'));
    }
}
