<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('confirm password screen can be rendered', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->get(route('password.confirm'))
        ->assertOk()
        ->assertSee('Konfirmasi Kata Sandi');
});

test('password can be confirmed with correct password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->post(route('password.confirm.store'), ['password' => 'secret-pass-123'])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('toast.type', 'success');

    expect(session('auth.password_confirmed_at'))->not->toBeNull();
});

test('password confirmation fails with wrong password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->from(route('password.confirm'))
        ->post(route('password.confirm.store'), ['password' => 'wrong-password'])
        ->assertRedirect(route('password.confirm'))
        ->assertSessionHasErrors('password');

    expect(session('auth.password_confirmed_at'))->toBeNull();
});

test('password confirmation is throttled after five invalid attempts', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->actingAs($user)
            ->post(route('password.confirm.store'), ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');
    }

    $this->actingAs($user)
        ->post(route('password.confirm.store'), ['password' => 'wrong-password'])
        ->assertStatus(429);
});

test('password can be changed with the current password without a recent confirmation', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->put(route('profile.security.password'), [
            'current_password' => 'secret-pass-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
});

test('expired confirmation does not block password change when current password is valid', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time() - 120])
        ->put(route('profile.security.password'), [
            'current_password' => 'secret-pass-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
});

test('password.confirm middleware expires after configured timeout', function () {
    config(['auth.password_timeout' => 60]);

    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time() - 120])
        ->put(route('profile.security.sessions'), [
            'password' => 'secret-pass-123',
        ])
        ->assertRedirect(route('password.confirm'));
});
