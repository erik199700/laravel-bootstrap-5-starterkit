<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyTwoFactorCodeRequest;
use App\Models\User;
use App\Services\Auth\TwoFactorService;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function __construct(protected TwoFactorService $twoFactor) {}

    /**
     * Show the two-factor challenge.
     */
    public function create(): View
    {
        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the challenge code / recovery code and complete login.
     *
     * @throws ValidationException
     */
    public function store(VerifyTwoFactorCodeRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('login.id');

        /** @var User|null $user */
        $user = $userId ? User::find($userId) : null;

        if (! $user || ! $this->twoFactor->isConfirmed($user)) {
            $request->session()->forget(['login.id', 'login.remember']);

            return redirect()->route('login')
                ->with('toast', Toast::error('Sesi login tidak valid. Silakan masuk kembali.'));
        }

        $code = $request->string('code')->toString();
        $recoveryCode = $request->string('recovery_code')->toString();

        $valid = false;

        if ($recoveryCode !== '') {
            $codes = $user->recoveryCodes();
            [$valid, $remaining] = $this->twoFactor->consumeRecoveryCode($codes, $recoveryCode);

            if ($valid) {
                $user->forceFill(['two_factor_recovery_codes' => $remaining])->save();
            }
        } else {
            $valid = $this->twoFactor->verify($user, $code);
        }

        if (! $valid) {
            throw ValidationException::withMessages([
                'code' => 'Kode autentikasi atau kode pemulihan tidak valid.',
            ]);
        }

        $remember = (bool) $request->session()->pull('login.remember', false);

        $request->session()->forget(['login.id', 'login.remember']);
        $request->session()->regenerate();

        Auth::login($user, $remember);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('toast', Toast::success('Verifikasi dua faktor berhasil.'));
    }
}
