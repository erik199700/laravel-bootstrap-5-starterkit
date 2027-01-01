<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\AuthenticateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\TwoFactorService;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        protected AuthenticateUser $authenticateUser,
        protected TwoFactorService $twoFactor,
    ) {}

    /**
     * Show the login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureNotRateLimited();

        try {
            $this->authenticateUser->execute($request->credentials());
        } catch (ValidationException $exception) {
            $request->recordFailedAttempt();

            throw $exception;
        }

        $request->clearRateLimit();

        $user = $request->user();

        if ($this->twoFactor->isEnabled($user) && ! $this->twoFactor->isConfirmed($user)) {
            return $this->startTwoFactorChallenge($request, $user);
        }

        if ($this->twoFactor->isConfirmed($user) && ! $this->twoFactor->isEnabled($user)) {
            $this->twoFactor->disable($user);
        }

        if ($this->twoFactor->isConfirmed($user)) {
            return $this->startTwoFactorChallenge($request, $user);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('toast', Toast::success('Selamat datang kembali, ' . $user->name . '.'));
    }

    /**
     * Destroy the authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user) {
            $user->forceFill(['remember_token' => null])->save();
        }

        return redirect()->route('login')
            ->with('toast', Toast::success('Anda telah keluar.'));
    }

    /**
     * Put the user into a pending two-factor challenge state.
     */
    protected function startTwoFactorChallenge(Request $request, User $user): RedirectResponse
    {
        Auth::logout();

        $request->session()->put([
            'login.id' => $user->getKey(),
            'login.remember' => $request->boolean('remember'),
        ]);

        $request->session()->regenerate();

        return redirect()->route('two-factor.challenge')
            ->with('toast', Toast::info('Masukkan kode autentikator Anda untuk melanjutkan.'));
    }
}
