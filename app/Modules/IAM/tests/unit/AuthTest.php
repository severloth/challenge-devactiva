<?php

use App\Modules\IAM\Models\User;

it('returns a token when credentials are valid', function () {
    $user = User::factory()->create(['password' => bcrypt('secret')]);

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'secret',
    ]);

    expect($response->json('token'))->not->toBeNull();
});

it('returns 401 when credentials are wrong', function () {
    User::factory()->create(['email' => 'user@test.com']);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'user@test.com',
        'password' => 'wrong',
    ]);

    expect($response->status())->toBe(401);
});

it('returns 403 when the user is inactive', function () {
    $user = User::factory()->inactive()->create(['password' => bcrypt('secret')]);

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'secret',
    ]);

    expect($response->status())->toBe(403);
});

it('returns 200 when logout is successful', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/auth/logout');

    expect($response->status())->toBe(200);
});
