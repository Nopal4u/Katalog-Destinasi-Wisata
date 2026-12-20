<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('registrasi berhasil mengembalikan 201 beserta user dan token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()
        ->assertJsonPath('message', 'Registrasi berhasil')
        ->assertJsonPath('data.user.name', 'Budi Santoso')
        ->assertJsonPath('data.user.email', 'budi@example.com')
        ->assertJsonMissingPath('data.user.password')
        ->assertJsonStructure([
            'data' => [
                'user' => ['id', 'name', 'email'],
                'token',
            ],
        ]);

    expect($response->json('data.token'))->toBeString()->not->toBeEmpty();

    $user = User::where('email', 'budi@example.com')->firstOrFail();
    expect(Hash::check('password123', $user->password))->toBeTrue();
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('registrasi dengan email duplikat ditolak 422', function () {
    User::factory()->create(['email' => 'budi@example.com']);

    $response = $this->postJson('/api/register', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => 'Email sudah terdaftar.']);
    $this->assertDatabaseCount('users', 1);
});

test('login berhasil mengembalikan 200 beserta user dan token', function () {
    User::factory()->create([
        'email' => 'budi@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'budi@example.com',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonPath('message', 'Login berhasil')
        ->assertJsonPath('data.user.email', 'budi@example.com')
        ->assertJsonMissingPath('data.user.password');

    expect($response->json('data.token'))->toBeString()->not->toBeEmpty();
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('login dengan password salah ditolak 401', function () {
    User::factory()->create([
        'email' => 'budi@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'budi@example.com',
        'password' => 'password-salah',
    ]);

    $response->assertUnauthorized()
        ->assertJsonPath('message', 'Email atau password salah');
    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('profile dengan token valid mengembalikan 200 tanpa data sensitif', function () {
    $user = User::factory()->create([
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
    ]);
    $token = $user->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->getJson('/api/profile');

    $response->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.name', 'Budi Santoso')
        ->assertJsonPath('data.email', 'budi@example.com')
        ->assertJsonMissingPath('data.password')
        ->assertJsonMissingPath('data.remember_token');
});

test('profile dengan token palsu mengembalikan 401 json', function () {
    // Sengaja tanpa header Accept untuk memastikan error API tetap JSON.
    $response = $this->withToken('token-palsu-tidak-valid')->get('/api/profile');

    $response->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
});

test('logout menghapus token aktif dan mengembalikan 200', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/logout');

    $response->assertOk()
        ->assertJsonPath('message', 'Logout berhasil');
    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('profile dengan token lama setelah logout mengembalikan 401', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;

    $this->withToken($token)->postJson('/api/logout')->assertOk();

    // Reset guard agar token lama benar-benar diverifikasi ulang dalam proses test yang sama.
    $this->app['auth']->forgetGuards();

    $this->withToken($token)->getJson('/api/profile')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
});
