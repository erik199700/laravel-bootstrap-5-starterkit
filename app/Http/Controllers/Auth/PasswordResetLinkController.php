<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ForgotPassword;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Support\Auth\PasswordResetFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function __construct(
        protected ForgotPassword $forgotPassword
    ) {}

    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = $this->forgotPassword->execute($request->validated());

        return redirect()->route('password.request')
            ->with('toast', PasswordResetFeedback::linkStatus($status));
    }
}
