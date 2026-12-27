<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_mengembalikan_token(): void
    {
        User::factory()->admin()->create([
            'email'    => 'aris@akademik.test',
            'password' => 'rahasia123',
        ]);

        $this->postJson('/api/v1/login', [
            'email'       => 'aris@akademik.test',
            'password'    => 'rahasia123',
            'device_name' => 'phpunit',
        ])
            ->assertCreated()
            ->assertJsonStructure([
                'token',
                'type',
                'abilities',
                'user' => ['id', 'name', 'email', 'role'],
            ])
            ->assertJsonPath('abilities', ['mahasiswa:baca', 'mahasiswa:tulis']);

        // Token benar-benar tersimpan (hash-nya) di database
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        User::factory()->create([
            'email'    => 'aris@akademik.test',
            'password' => 'rahasia123',
        ]);

        $this->postJson('/api/v1/login', [
            'email'       => 'aris@akademik.test',
            'password'    => 'salah',
            'device_name' => 'phpunit',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'Email atau password salah.']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_me_tanpa_token_menghasilkan_401(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Belum login atau token tidak berlaku.']);
    }

    public function test_me_menampilkan_user_pemilik_token(): void
    {
        $admin = User::factory()->admin()->create();

        // Token asli (tersimpan di database), dikirim lewat header Authorization: Bearer
        $token = $admin->createToken('phpunit', ['mahasiswa:baca'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', $admin->email)
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonPath('data.abilities', ['mahasiswa:baca']);
    }
}
