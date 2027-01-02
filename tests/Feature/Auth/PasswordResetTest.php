<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

test('forgot password screen can be rendered', function () {
    $this->get('/forgot-password')->assertOk();
});

test('reset password link is sent and toast shown', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->post('/forgot-password', ['email' => $user->email]);

    $response->assertRedirect(route('password.request'))
        ->assertSessionHas('toast.type', 'success');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('forgot password does not reveal whether email exists', function () {
    Notification::fake();

    $response = $this->post('/forgot-password', ['email' => 'unknown@example.com']);

    $response->assertSessionHasNoErrors()
        ->assertSessionHas('toast.type', 'success');
});

test('forgot password rejects email addresses longer than 255 characters', function () {
    $email = str_repeat('a', 244).'@example.com';

    $this->post('/forgot-password', ['email' => $email])
        ->assertSessionHasErrors('email');
});

test('password can be reset with valid token', function () {
    Notification::fake();

    $user = User::factory()->create();

    $token = Password::broker()->createToken($user);

    $response = $this->post(route('password.update', ['token' => $token]), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHas('toast.type', 'success');

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
});

test('password reset rejects oversized email and password values', function () {
    $token = Str::random(40);

    $this->from(route('password.reset', ['token' => $token]))->post(
        route('password.update', ['token' => $token]),
        [
            'token' => $token,
            'email' => str_repeat('a', 244).'@example.com',
            'password' => str_repeat('x', 256),
            'password_confirmation' => str_repeat('x', 256),
        ],
    )->assertSessionHasErrors(['email', 'password', 'password_confirmation']);
});

test('reset password screen can be rendered', function () {
    $token = Str::random(40);

    $this->get(route('password.reset', ['token' => $token]))
        ->assertOk()
        ->assertSee($token);
});

test('password reset fails with invalid token', function () {
    $user = User::factory()->create();

    $this->from(route('password.reset', ['token' => 'bad-token']))->post(
        route('password.update', ['token' => 'bad-token']),
        [
            'token' => 'bad-token',
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ],
    )->assertSessionHas('toast.type', 'error');
});
