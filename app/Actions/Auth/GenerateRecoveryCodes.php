<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\TwoFactorService;

class GenerateRecoveryCodes
{
    public function __construct(protected TwoFactorService $twoFactor) {}

    /**
     * @return list<string>
     */
    public function execute(User $user): array
    {
        $codes = $this->twoFactor->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => $codes,
        ])->save();

        return $codes;
    }
}
