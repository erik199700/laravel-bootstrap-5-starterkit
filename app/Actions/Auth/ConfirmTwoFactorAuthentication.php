<?php

namespace App\Actions\Auth;


use App\Models\User;
use App\Services\Auth\TwoFactorService;

class ConfirmTwoFactorAuthentication
{
    public function __construct(protected TwoFactorService $twoFactor) {}

    public function execute(User $user, string $code): bool
    {
        if (! $this->twoFactor->verify($user, $code)) {
            return false;
        }

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();

        return true;
    }
}
