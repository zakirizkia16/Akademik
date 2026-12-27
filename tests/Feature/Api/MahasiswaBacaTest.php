<?php

namespace Tests\Feature\Api;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaBacaTest extends TestCase
{
    // Setiap test mulai dari database kosong (SQLite :memory:, diatur di phpunit.xml)
    use RefreshDatabase;

    public function test_daftar_mahasiswa_bisa_dibaca_tanpa_token(): void
    {
        // Arrange: siapkan 3 mahasiswa
        Mahasiswa::factory()->count(3)->create();

        // Act: kirim request seperti client
        $response = $this->getJson('/api/v1/mahasiswa');

        // Assert: periksa status dan bentuk JSON (sesuai MahasiswaResource P14)
        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [[
                    'nim',
                    'nama',
                    'angkatan',
                    'status',
                    'foto_url',
                    'punya_dokumen',
                    'prodi' => ['kode', 'ketua'],
                ]],
                'links',
                'meta' => ['current_page', 'per_page', 'total'],
            ]);
    }

    public function test_detail_mahasiswa_menampilkan_data_yang_benar(): void
    {
        $mahasiswa = Mahasiswa::factory()->create([
            'nim'  => '20240001',
            'nama' => 'Aris Rismayana',
        ]);

        $this->getJson('/api/v1/mahasiswa/20240001')
            ->assertOk()
            ->assertJsonPath('data.nama', 'Aris Rismayana')
            ->assertJsonPath('data.prodi.kode', $mahasiswa->programStudi->prodi)
            ->assertJsonPath('data.foto_url', null);
    }

    public function test_nim_yang_tidak_ada_menghasilkan_404_json(): void
    {
        $this->getJson('/api/v1/mahasiswa/99999999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Data tidak ditemukan.']);
    }

    public function test_per_page_lebih_dari_50_ditolak(): void
    {
        $this->getJson('/api/v1/mahasiswa?per_page=100')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }
}
