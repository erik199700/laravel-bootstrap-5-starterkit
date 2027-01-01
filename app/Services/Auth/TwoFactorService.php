<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Contracts\Encryption\DecryptException;

/**
 * Manual TOTP (RFC 6238) service — referensi alur Fortify TwoFactorAuthenticatable.
 * Secret & recovery codes dienkripsi di database lewat cast 'encrypted'.
 */
class TwoFactorService
{
    public const CODE_LENGTH = 6;

    public const PERIOD = 30;

    public const WINDOW = 1;

    public const RECOVERY_CODE_COUNT = 8;

    /**
     * Generate a new base32 secret (160-bit, 32 chars, RFC 4648).
     */
    public function generateSecret(): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $alphabet[random_int(0, 31)];
        }

        return $secret;
    }

    /**
     * Build an otpauth:// provisioning URI for authenticator apps.
     */
    public function provisioningUri(User $user, string $secret): string
    {
        $issuer = rawurlencode((string) config('app.name', 'Qi-start'));
        $label = rawurlencode($issuer . ':' . $user->email);

        return 'otpauth://totp/' . $label . '?secret=' . $secret . '&issuer=' . $issuer . '&algorithm=SHA1&digits=6&period=30';
    }

    /**
     * Verify a 6-digit TOTP code against the user's secret.
     */
    public function verify(User $user, ?string $code): bool
    {
        $secret = $this->secret($user);

        if ($secret === null || ! preg_match('/^\d{6}$/', (string) $code)) {
            return false;
        }

        $timestamp = (int) floor(time() / self::PERIOD);

        for ($offset = -self::WINDOW; $offset <= self::WINDOW; $offset++) {
            if (hash_equals($this->code($secret, $timestamp + $offset), (string) $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate the TOTP code for a given counter.
     */
    public function code(string $secret, int $counter): string
    {
        $key = $this->base32Decode($secret);
        $binaryCounter = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac('sha1', $binaryCounter, $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $value = ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF);

        return str_pad((string) ($value % (10 ** self::CODE_LENGTH)), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }

    /**
     * Generate plain recovery codes (8 chars, grouped with a dash).
     *
     * @return list<string>
     */
    public function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < self::RECOVERY_CODE_COUNT; $i++) {
            $codes[] = Str::upper(Str::random(4)) . '-' . Str::upper(Str::random(4));
        }

        return array_values(array_unique($codes));
    }

    /**
     * Consume a recovery code (one-time). Returns true if valid.
     *
     * @param  list<string>  $codes
     * @return array{0: bool, 1: list<string>}
     */
    public function consumeRecoveryCode(array $codes, string $candidate): array
    {
        $normalized = Str::upper(trim($candidate));

        foreach ($codes as $index => $code) {
            if (hash_equals(Str::upper($code), $normalized)) {
                unset($codes[$index]);

                return [true, array_values($codes)];
            }
        }

        return [false, $codes];
    }

    public function secret(User $user): ?string
    {
        $value = $user->two_factor_secret;

        if (! is_string($value) || $value === '') {
            return null;
        }

        try {
            return decrypt($value);
        } catch (DecryptException) {
            return null;
        }
    }

    public function isEnabled(User $user): bool
    {
        return is_string($user->two_factor_secret) && $user->two_factor_secret !== '';
    }

    public function isConfirmed(User $user): bool
    {
        return $user->two_factor_confirmed_at !== null;
    }

    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
    }

    /**
     * Base32 decode (RFC 4648).
     */
    protected function base32Decode(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $secret) ?? '');
        $binary = '';

        foreach (str_split($secret) as $char) {
            $value = strpos($alphabet, $char);
            if ($value === false) {
                return '';
            }
            $binary .= str_pad(decbin($value), 5, '0', STR_PAD_LEFT);
        }

        $output = '';
        foreach (str_split($binary, 8) as $byte) {
            if (strlen($byte) === 8) {
                $output .= chr((int) bindec($byte));
            }
        }

        return $output;
    }
}
