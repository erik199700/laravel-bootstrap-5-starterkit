<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->configureEmailVerification();
    }

    /**
     * Ganti isi email verifikasi bawaan Laravel ke bahasa Indonesia.
     */
    protected function configureEmailVerification(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifikasi alamat email Anda')
                ->greeting('Halo, '.$notifiable->name.'!')
                ->line('Klik tombol di bawah ini untuk memverifikasi alamat email Anda.')
                ->action('Verifikasi Email', $url)
                ->line('Tautan ini berlaku selama '.config('auth.verification.expire', 60).' menit.')
                ->line('Jika Anda tidak merasa membuat akun, abaikan email ini.');
        });
    }

    /**
     * Rate limiter bernama untuk route autentikasi (throttle:login, dst).
     * Layering: throttle route + RateLimiter\(LoginRequest) di controller.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(Str::lower($request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id').'|'.$request->ip());
        });

        RateLimiter::for('password-confirmation', function (Request $request) {
            return Limit::perMinute(5)->by($this->authenticatedUserRateLimitKey($request));
        });

        RateLimiter::for('password-change', function (Request $request) {
            return Limit::perMinute(5)->by($this->authenticatedUserRateLimitKey($request));
        });

        RateLimiter::for('two-factor-confirmation', function (Request $request) {
            return Limit::perMinute(5)->by($this->authenticatedUserRateLimitKey($request));
        });

        RateLimiter::for('two-factor-management', function (Request $request) {
            return Limit::perMinute(5)->by($this->authenticatedUserRateLimitKey($request));
        });
    }

    private function authenticatedUserRateLimitKey(Request $request): string
    {
        $userId = $request->user()?->getAuthIdentifier() ?? 'guest';

        return $userId.'|'.$request->ip();
    }
}
