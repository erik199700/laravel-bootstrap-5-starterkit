<?php

use App\Models\User;
use App\Support\Toast;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('toast success flash is rendered in the layout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['toast' => Toast::success('Pesan sukses')])
        ->get(route('profile.index'))
        ->assertOk()
        ->assertSee('sst-toast--success', false)
        ->assertSee('Pesan sukses');
});

test('toast error, warning and info are rendered with the correct type', function (string $method, string $type) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['toast' => Toast::$method('Pesan '.$type)])
        ->get(route('profile.index'))
        ->assertOk()
        ->assertSee('sst-toast--'.$type, false)
        ->assertSee('Pesan '.$type);
})->with([
    ['error', 'error'],
    ['warning', 'warning'],
    ['info', 'info'],
]);

test('validation errors are rendered as a toast and as field errors', function () {
    $response = $this->followingRedirects()->from('/login')->post('/login', [
        'email' => 'bukan-email',
        'password' => '',
    ]);

    $response->assertOk()
        ->assertSee('sst-toast--error', false)
        ->assertSee('Email harus berupa format email yang valid.')
        ->assertSee('field-error', false);
});

test('multiple validation errors are collapsed into one toast', function () {
    $response = $this->followingRedirects()->from('/register')->post('/register', [
        'name' => '',
        'email' => 'invalid',
        'password' => 'short',
        'password_confirmation' => 'other',
    ]);

    $html = $response->assertOk()->getContent();

    expect(substr_count($html, 'sst-toast--error'))->toBe(1)
        ->and($html)->toContain('Nama wajib diisi.');
});

test('no toast markup is rendered when there is no message', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.index'))
        ->assertOk()
        ->assertDontSee('sst-toast-container', false);
});

test('toast is escaped against XSS', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['toast' => Toast::success('<script>alert("xss")</script>')])
        ->get(route('profile.index'))
        ->assertOk()
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
});

test('toast message is not shown twice after refresh', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['toast' => Toast::info('Sekali saja')])
        ->get(route('profile.index'))
        ->assertSee('Sekali saja');

    // Refresh memakai session yang sama; flash sudah di-flush sehingga tidak tampil lagi.
    $this->flushSession()
        ->get(route('profile.index'))
        ->assertDontSee('Sekali saja');
});

test('auth layout also renders toast', function () {
    $this->withSession(['toast' => Toast::success('Registrasi berhasil')])
        ->get(route('login'))
        ->assertOk()
        ->assertSee('sst-toast--success', false)
        ->assertSee('Registrasi berhasil');
});

test('toast does not expose sensitive validation values', function () {
    $response = $this->followingRedirects()->from('/login')->post('/login', [
        'email' => 'user@example.com',
        'password' => 'super-secret-password',
    ]);

    $response->assertOk()
        ->assertDontSee('super-secret-password');
});
