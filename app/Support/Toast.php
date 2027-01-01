<?php

namespace App\Support;

/**
 * Kontrak standar flash message untuk Global Toast Notification.
 *
 * Semua controller mengirim notifikasi lewat helper ini agar format
 * flash session ('toast') konsisten di seluruh aplikasi:
 *
 *   return redirect()->route('dashboard')->with('toast', Toast::success('Login berhasil.'));
 */
final class Toast
{
    public const TYPES = ['success', 'error', 'warning', 'info'];

    /**
     * Build a toast payload.
     *
     * @param  array{autohide?: bool, delay?: int}  $options
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function make(string $type, string $message, array $options = []): array
    {
        if (! in_array($type, self::TYPES, true)) {
            $type = 'info';
        }

        return [
            'type' => $type,
            'message' => $message,
            'autohide' => (bool) ($options['autohide'] ?? true),
            'delay' => max(0, (int) ($options['delay'] ?? 5000)),
        ];
    }

    /**
     * @param  array{autohide?: bool, delay?: int}  $options
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function success(string $message, array $options = []): array
    {
        return self::make('success', $message, $options);
    }

    /**
     * @param  array{autohide?: bool, delay?: int}  $options
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function error(string $message, array $options = []): array
    {
        return self::make('error', $message, $options);
    }

    /**
     * @param  array{autohide?: bool, delay?: int}  $options
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function warning(string $message, array $options = []): array
    {
        return self::make('warning', $message, $options);
    }

    /**
     * @param  array{autohide?: bool, delay?: int}  $options
     * @return array{type: string, message: string, autohide: bool, delay: int}
     */
    public static function info(string $message, array $options = []): array
    {
        return self::make('info', $message, $options);
    }
}
