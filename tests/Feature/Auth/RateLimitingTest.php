<?php

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    RateLimiter::clear('login|' . mb_strtolower('limit@example.com') . '|127.0.0.1');
});

test('login is throttled after five failed attempts and returns 429', function () {
    $user = User::factory()->verified()->create([
        'email' => 'limit@example.com',
        'password' => Hash::make('secret-pass-123'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret-pass-123',
    ])->assertStatus(429);

    $this->assertGuest();
});

test('throttle key is scoped per email and ip', function () {
    $userA = User::factory()->verified()->create(['email' => 'a@example.com']);
    $userB = User::factory()->verified()->create(['email' => 'b@example.com']);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', ['email' => $userA->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
    }

    // User B dari IP yang sama masih bisa mencoba login (kunci berbeda).
    $this->post('/login', ['email' => $userB->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));
});

test('login limiter resets after successful login', function () {
    $user = User::factory()->verified()->create([
        'email' => 'limit@example.com',
        'password' => Hash::make('secret-pass-123'),
    ]);

    for ($i = 0; $i < 3; $i++) {
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-123'])
        ->assertRedirect(route('dashboard'));

    expect(RateLimiter::attempts('login|' . mb_strtolower($user->email) . '|127.0.0.1'))->toBe(0);
});

test('forgot password route is throttled after five requests', function () {
    config(['mail.default' => 'log']);

    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        $this->post('/forgot-password', ['email' => $user->email]);
    }

    $this->post('/forgot-password', ['email' => $user->email])->assertStatus(429);
});

test('named login limiter returns expected limit and key', function () {
    $request = Request::create('/login', 'POST', ['email' => 'SomeEmail@Example.com']);
    $request->server->set('REMOTE_ADDR', '10.0.0.5');

    $limit = RateLimiter::limiter('login')($request);

    expect($limit)->toBeInstanceOf(Limit::class)
        ->and($limit->maxAttempts)->toBe(5)
        ->and($limit->key)->toBe('someemail@example.com|10.0.0.5');
});

test('two factor challenge limiter is keyed by pending user id and ip', function () {
    $request = Request::create('/two-factor-challenge', 'POST');
    $request->server->set('REMOTE_ADDR', '10.0.0.5');
    $request->setLaravelSession(app('session.store'));
    $request->session()->put('login.id', 42);

    $limit = RateLimiter::limiter('two-factor')($request);

    expect($limit->maxAttempts)->toBe(5)
        ->and($limit->key)->toBe('42|10.0.0.5');
});
