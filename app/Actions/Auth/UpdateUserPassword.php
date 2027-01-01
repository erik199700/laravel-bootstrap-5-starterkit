<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateUserPassword
{
    /**
     * Perbarui kata sandi user dan batalkan sesi lain.
     */
    public function execute(User $user, string $password): void
    {
        $user->forceFill([
            'password' => Hash::make($password),
            'remember_token' => null,
        ])->save();
    }
}
