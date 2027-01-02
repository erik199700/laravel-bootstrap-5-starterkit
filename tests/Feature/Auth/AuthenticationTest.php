<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

test('registered user can log in and reach dashboard', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'remember' => true,
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('invalid credentials fail with validation error', function () {
    $user = User::factory()->create();

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('login rejects email addresses longer than 255 characters', function () {
    $email = str_repeat('a', 244).'@example.com';

    $this->post('/login', [
        'email' => $email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');
});

test('login is rate limited after five failed attempts', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(429);
    expect(RateLimiter::tooManyAttempts('login|'.$user->email.'|127.0.0.1', 5))->toBeTrue();
    $this->assertGuest();
});

test('registration redirects to login and does not authenticate', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('toast.type', 'success');
    $this->assertGuest();
    $this->assertDatabaseHas('users', ['email' => 'new@example.com']);
});

test('authenticated user can log out', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $response->assertRedirect(route('login'));
    $this->assertGuest();
    $response->assertSessionHas('toast.type', 'success');
});
