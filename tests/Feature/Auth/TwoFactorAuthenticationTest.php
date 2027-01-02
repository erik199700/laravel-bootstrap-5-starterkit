<?php

use App\Models\User;
use App\Services\Auth\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

function totpCodeFor(User $user): string
{
    $service = app(TwoFactorService::class);
    $secret = $service->secret($user);

    return $service->code($secret, (int) floor(time() / TwoFactorService::PERIOD));
}

test('two factor can be enabled and requires confirmation', function () {
    $user = User::factory()->verified()->create();

    $response = $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $response->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'info');

    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeTrue()
        ->and($user->hasConfirmedTwoFactor())->toBeFalse()
        ->and($user->recoveryCodes())->toHaveCount(TwoFactorService::RECOVERY_CODE_COUNT);
});

test('two factor can be confirmed with valid totp code', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $user->refresh();
    $code = totpCodeFor($user);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.confirm'), ['code' => $code])
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success')
        ->assertSessionHas('recovery_codes_visible', true);

    expect($user->fresh()->hasConfirmedTwoFactor())->toBeTrue();

    $recoveryCode = $user->fresh()->recoveryCodes()[0];

    $this->get(route('profile.security'))->assertSee($recoveryCode);
    $this->get(route('profile.security'))->assertDontSee($recoveryCode);
});

test('two factor confirmation fails with invalid code', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.confirm'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    expect($user->fresh()->hasConfirmedTwoFactor())->toBeFalse();
});

test('two factor secret is stored encrypted in the database', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $raw = DB::table('users')->where('id', $user->getKey())->value('two_factor_secret');
    $service = app(TwoFactorService::class);

    expect($raw)->not->toBe($service->secret($user->fresh()))
        ->and(json_decode((string) $raw, true))->toBeNull();
});

test('two factor can be disabled', function () {
    $user = User::factory()->verified()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('TESTSECRETTESTSECRETTESTSECRET1234'),
        'two_factor_recovery_codes' => ['AAAA-BBBB', 'CCCC-DDDD'],
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->delete(route('two-factor.disable'))
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');

    $fresh = $user->fresh();
    expect($fresh->hasTwoFactorEnabled())->toBeFalse()
        ->and($fresh->hasConfirmedTwoFactor())->toBeFalse()
        ->and($fresh->recoveryCodes())->toBe([]);
});

test('enabling two factor requires password confirmation', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->post(route('two-factor.enable'))
        ->assertRedirect(route('password.confirm'));

    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('login with confirmed two factor redirects to challenge', function () {
    $user = User::factory()->verified()->confirmedTwoFactor()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->assertGuest();
    expect(session('login.id'))->toBe($user->getKey());
});

test('two factor challenge with valid code completes login', function () {
    RateLimiter::clear('two-factor');
    $user = User::factory()->verified()->confirmedTwoFactor()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.challenge'));

    $code = totpCodeFor($user);

    $this->post(route('two-factor.challenge.store'), ['code' => $code])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('toast.type', 'success');

    $this->assertAuthenticatedAs($user);
    expect(session('login.id'))->toBeNull();
});

test('two factor challenge rejects invalid code', function () {
    $user = User::factory()->verified()->confirmedTwoFactor()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);

    $this->post(route('two-factor.challenge.store'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('two factor challenge cannot be accessed without pending login', function () {
    $this->get(route('two-factor.challenge'))->assertOk();
    $this->post(route('two-factor.challenge.store'), ['code' => '123456'])
        ->assertRedirect(route('login'))
        ->assertSessionHas('toast.type', 'error');

    $this->assertGuest();
});

test('two factor challenge accepts a recovery code and consumes it', function () {
    RateLimiter::clear('two-factor');
    $user = User::factory()->verified()->confirmedTwoFactor()->create();
    $user->forceFill([
        'two_factor_recovery_codes' => ['ABCD-1234', 'EFGH-5678'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.challenge'));

    $this->post(route('two-factor.challenge.store'), [
        'recovery_code' => 'ABCD-1234',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->recoveryCodes())->toBe(['EFGH-5678']);
});

test('recovery code cannot be used twice', function () {
    RateLimiter::clear('two-factor');
    $user = User::factory()->verified()->confirmedTwoFactor()->create();
    $user->forceFill([
        'two_factor_recovery_codes' => ['ABCD-1234'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.challenge.store'), ['recovery_code' => 'ABCD-1234'])
        ->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);

    // logout then try to reuse the code (hindari throttle login dengan sesi baru)
    $this->post('/logout');
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.challenge.store'), ['recovery_code' => 'ABCD-1234'])
        ->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('two factor challenge is rate limited', function () {
    RateLimiter::clear('two-factor');
    $user = User::factory()->verified()->confirmedTwoFactor()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('two-factor.challenge.store'), ['code' => '000000']);
    }

    $this->post(route('two-factor.challenge.store'), ['code' => '000000'])
        ->assertStatus(429);

    $this->assertGuest();
});

test('two factor setup confirmation is throttled after five invalid codes', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $secret = app(TwoFactorService::class)->secret($user->fresh());
    $invalidCode = app(TwoFactorService::class)->code(
        $secret,
        (int) floor(time() / TwoFactorService::PERIOD) - 10,
    );

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->post(route('two-factor.confirm'), ['code' => $invalidCode])
            ->assertSessionHasErrors('code');
    }

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.confirm'), ['code' => $invalidCode])
        ->assertStatus(429);
});

test('recovery codes cannot be retrieved through a separate endpoint', function () {
    $user = User::factory()->verified()->confirmedTwoFactor()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get('/user/two-factor-authentication/recovery-codes')
        ->assertStatus(405);
});

test('recovery codes can be regenerated when two factor confirmed', function () {
    $user = User::factory()->verified()->confirmedTwoFactor()->create();
    $user->forceFill(['two_factor_recovery_codes' => ['OLD-CODE']])->save();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.recovery-codes.regenerate'))
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');

    $fresh = $user->fresh();
    expect($fresh->recoveryCodes())->toHaveCount(TwoFactorService::RECOVERY_CODE_COUNT)
        ->and($fresh->recoveryCodes())->not->toContain('OLD-CODE');
});

test('recovery codes cannot be regenerated when two factor not confirmed', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.recovery-codes.regenerate'))
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'error');
});

test('recovery codes are stored encrypted in database', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    // Baca langsung dari tabel (bypass cast Eloquent) untuk melihat nilai mentah.
    $raw = DB::table('users')->where('id', $user->getKey())->value('two_factor_recovery_codes');

    $decoded = json_decode((string) $raw, true);

    expect($raw)->toBeString()
        ->and($decoded)->toBeNull();
});

test('two factor totp rejects expired or malformed codes', function () {
    $user = User::factory()->verified()->confirmedTwoFactor()->create();
    $service = app(TwoFactorService::class);
    $secret = $service->secret($user);

    // code from 10 periods ago (300 seconds) is outside ±1 window
    $oldCode = $service->code($secret, (int) floor(time() / TwoFactorService::PERIOD) - 10);

    expect($service->verify($user, $oldCode))->toBeFalse()
        ->and($service->verify($user, 'abcdef'))->toBeFalse()
        ->and($service->verify($user, ''))->toBeFalse()
        ->and($service->verify($user, null))->toBeFalse();
});
