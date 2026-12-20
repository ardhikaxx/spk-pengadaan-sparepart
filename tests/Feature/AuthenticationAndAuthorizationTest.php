<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guests are redirected to login for protected application pages', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with([
    '/dashboard',
    '/spareparts',
    '/usage-logs',
    '/criteria',
    '/moora',
    '/results',
    '/history',
]);

test('division user can log in with username or email and log out cleanly', function () {
    $user = User::factory()->stafPengadaan()->create([
        'username' => 'staf_divisi',
        'email' => 'staf@example.test',
        'password' => Hash::make('secret123'),
    ]);

    $this->post(route('login.store'), [
        'username' => 'staf_divisi',
        'password' => 'secret123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();

    $this->post(route('login.store'), [
        'username' => 'staf@example.test',
        'password' => 'secret123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('login fails when username does not exist or password is incorrect', function () {
    User::factory()->stafPengadaan()->create([
        'username' => 'staf_divisi',
        'password' => Hash::make('correctpass'),
    ]);

    $this->post(route('login.store'), [
        'username' => 'staf_divisi',
        'password' => 'wrongpass',
    ])->assertSessionHasErrors('username');

    $this->assertGuest();

    $this->post(route('login.store'), [
        'username' => 'unknown_user',
        'password' => 'correctpass',
    ])->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('user seeder provisions a single division user account without role selection on login page', function () {
    $this->seed(UserSeeder::class);

    expect(User::query()->count())->toBe(1);
    expect(User::query()->firstOrFail()->username)->toBe('staf');

    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('name="role"', false)
        ->assertDontSee('Atasan');
});

test('authenticated division user can access all application pages', function (string $url) {
    $user = User::factory()->stafPengadaan()->create();

    $this->actingAs($user)->get($url)->assertOk();
})->with([
    '/dashboard',
    '/spareparts',
    '/usage-logs',
    '/criteria',
    '/moora',
    '/results',
    '/history',
]);
