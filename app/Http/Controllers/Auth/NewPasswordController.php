<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ResetUserPassword;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Support\Auth\PasswordResetFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function __construct(
        protected ResetUserPassword $resetUserPassword,
    ) {}

    /**
     * Show the password reset form.
     */
    public function create(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(ResetPasswordRequest $request, string $token): RedirectResponse
    {
        $status = $this->resetUserPassword->execute(
            $request->validated(),
            $token,
        );

        $feedback = PasswordResetFeedback::resetStatus($status);

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('toast', $feedback);
        }

        return back()->withInput($request->only('email'))->with('toast', $feedback);
    }
}
