<?php

use App\Models\User;

it('rejects guest writes before validating student data', function (): void {
    $this->postJson('/api/v1/mahasiswa', [])->assertUnauthorized()
        ->assertJsonPath('message', 'Belum login atau token tidak berlaku.');
});

it('expires a personal access token after eight hours', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('laptop')->plainTextToken;
    $this->travel(481)->minutes();
    $this->withToken($token)->getJson('/api/v1/me')->assertUnauthorized();
});
