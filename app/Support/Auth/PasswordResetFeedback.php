<?php

namespace App\Support\Auth;

use App\Support\Toast;
use Illuminate\Support\Facades\Password;

class PasswordResetFeedback
{
    /**
     * Resolve toast metadata for a password reset link request.
     *
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function linkStatus(string $status): array
    {
        // Respons netral untuk SENT, INVALID_USER, maupun RESET_THROTTLED
        // agar tidak membocorkan apakah email terdaftar (cegah user enumeration).
        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER || $status === Password::RESET_THROTTLED) {
            return Toast::success('Jika email terdaftar, tautan reset kata sandi telah dikirim ke email Anda.');
        }

        return Toast::error('Gagal mengirim tautan reset kata sandi. Silakan coba lagi.');
    }

    /**
     * Resolve toast metadata for a password reset submission.
     *
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function resetStatus(string $status): array
    {
        if ($status === Password::PASSWORD_RESET) {
            return Toast::success('Kata sandi berhasil direset. Silakan masuk dengan kata sandi baru.');
        }

        return Toast::error('Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.');
    }
}
