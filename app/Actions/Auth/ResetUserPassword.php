<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Password;

class ResetUserPassword
{
    /**
     * Complete the password reset flow using Laravel's password broker.
     *
     * @param  array<string, mixed>  $credentials
     */
    public function execute(array $credentials, string $token): string
    {
        return Password::broker()->reset(
            [
                'email' => $credentials['email'],
                'token' => $token,
                'password' => $credentials['password'],
                'password_confirmation' => $credentials['password_confirmation'],
            ],
            function ($user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => null,
                ])->save();
            },
        );
    }
}
