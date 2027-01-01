<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Password;

class ForgotPassword
{
    /**
     * Execute the password reset link sending.
     */
    public function execute(array $data): string
    {
        return Password::sendResetLink([
            'email' => $data['email'],
        ]);
    }
}
