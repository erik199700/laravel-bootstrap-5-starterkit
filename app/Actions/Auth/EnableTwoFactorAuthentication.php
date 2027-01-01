<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\TwoFactorService;

class EnableTwoFactorAuthentication
{
    public function __construct(protected TwoFactorService $twoFactor) {}

    /**
     * Generate secret + recovery codes untuk user (belum dikonfirmasi).
     */
    public function execute(User $user): string
    {
        $secret = $this->twoFactor->generateSecret();

        $user->forceFill([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => $this->twoFactor->generateRecoveryCodes(),
            'two_factor_confirmed_at' => null,
        ])->save();

        return $secret;
    }
}
