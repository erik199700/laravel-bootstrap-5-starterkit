<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('security page can be rendered for authenticated user', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->get(route('profile.security'))
        ->assertOk()
        ->assertSee('Keamanan Akun')
        ->assertSee('Two-Factor Authentication');
});

test('profile page can be rendered and updated', function () {
    $user = User::factory()->verified()->create(['name' => 'Old Name']);

    $this->actingAs($user)->get(route('profile.index'))->assertOk()->assertSee('Old Name');

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'New Name',
            'email' => $user->email,
        ])
        ->assertRedirect(route('profile.index'))
        ->assertSessionHas('toast.type', 'success');

    expect($user->fresh()->name)->toBe('New Name');
});

test('changing email resets verification and sends new verification email', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => 'new-email@example.com',
        ])
        ->assertRedirect(route('verification.notice'))
        ->assertSessionHas('toast.type', 'info');

    $fresh = $user->fresh();
    expect($fresh->email)->toBe('new-email@example.com')
        ->and($fresh->hasVerifiedEmail())->toBeFalse();
});

test('profile update rejects email already used by another user', function () {
    User::factory()->create(['email' => 'taken@example.com']);
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => 'taken@example.com',
        ])
        ->assertSessionHasErrors('email');
});

test('password can be updated from security page and other sessions invalidated', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->put(route('profile.security.password'), [
            'current_password' => 'secret-pass-123',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');

    expect(Hash::check('new-password-456', $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->remember_token)->toBeNull();

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'new-password-456',
    ])->assertRedirect(route('dashboard'));

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secret-pass-123',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

test('password update rejects wrong current password', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->put(route('profile.security.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('secret-pass-123', $user->fresh()->password))->toBeTrue();
});

test('password change is throttled after five invalid current passwords', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->put(route('profile.security.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password-456',
                'password_confirmation' => 'new-password-456',
            ])
            ->assertSessionHasErrors('current_password');
    }

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->put(route('profile.security.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])
        ->assertStatus(429);
});

test('other sessions can be logged out with password confirmation', function () {
    config(['session.driver' => 'database']);
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    DB::table('sessions')->insert([
        ['id' => 'other-session', 'user_id' => $user->getKey(), 'ip_address' => '10.0.0.1', 'user_agent' => 'test', 'payload' => 'x', 'last_activity' => time()],
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->put(route('profile.security.sessions'), ['password' => 'secret-pass-123'])
        ->assertRedirect(route('profile.security'))
        ->assertSessionHas('toast.type', 'success');
});

test('other sessions logout rejects wrong password', function () {
    $user = User::factory()->verified()->create([
        'password' => Hash::make('secret-pass-123'),
    ]);

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->put(route('profile.security.sessions'), ['password' => 'wrong-password'])
        ->assertSessionHasErrors('password');
});

test('security settings routes require password confirmation', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->put(route('profile.security.sessions'), ['password' => 'password'])
        ->assertRedirect(route('password.confirm'));
});
