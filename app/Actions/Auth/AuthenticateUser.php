<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    /**
     * Execute the authentication.
     *
     * @throws ValidationException
     */
    public function execute(AuthCredentials $credentials): bool
    {
        if (! Auth::attempt([
            'email' => $credentials->email,
            'password' => $credentials->password,
        ], $credentials->remember)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau kata sandi tidak sesuai.'],
            ]);
        }

        return true;
    }
}
