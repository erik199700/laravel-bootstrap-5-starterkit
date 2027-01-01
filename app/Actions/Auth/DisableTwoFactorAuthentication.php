<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\TwoFactorService;

class DisableTwoFactorAuthentication
{
    public function __construct(protected TwoFactorService $twoFactor) {}

    public function execute(User $user): void
    {
        $this->twoFactor->disable($user);
    }
}
