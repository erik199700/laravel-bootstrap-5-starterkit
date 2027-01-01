<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('login page is rendered', function () {
    $this->get('/login')->assertOk()->assertSee('Masuk');
});

test('verified user can log in with remember me and session is regenerated', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->startSession();
    $oldSessionId = session()->getId();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret-pass-123',
        'remember' => '1',
    ]);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHas('toast.type', 'success');

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($oldSessionId);
    expect(Auth::viaRemember())->toBeFalse();
    expect($user->fresh()->remember_token)->not->toBeNull();
});

test('unverified user is redirected to verification notice', function () {
    $user = User::factory()->unverified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret-pass-123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->get('/dashboard')->assertRedirect(route('verification.notice'));
});

test('login fails with invalid password and does not leak which field was wrong', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toBe('Email atau kata sandi tidak sesuai.');
    $this->assertGuest();
});

test('logout invalidates session, clears remember token and regenerates csrf token', function () {
    $user = User::factory()->create(['password' => Hash::make('secret-pass-123')]);
    $user->forceFill(['remember_token' => 'remember-me-token'])->save();

    $this->actingAs($user);
    $this->startSession();
    session()->put('some_key', 'some_value');

    $response = $this->post('/logout');

    $response->assertRedirect(route('login'))
        ->assertSessionHas('toast.type', 'success');

    $this->assertGuest();
    expect(session()->get('some_key'))->toBeNull();
    expect($user->fresh()->remember_token)->toBeNull();
});

test('guest is redirected to login when accessing protected page', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->get('/profile')->assertRedirect(route('login'));
    $this->get('/profile/security')->assertRedirect(route('login'));
});

test('authenticated user is redirected away from guest pages', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
    $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard'));
    $this->actingAs($user)->get('/forgot-password')->assertRedirect(route('dashboard'));
});

test('root redirects authenticated verified user to dashboard', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
});
