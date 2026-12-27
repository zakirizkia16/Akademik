<?php

namespace Tests\Feature\Api;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MahasiswaTulisTest extends TestCase
{
    use RefreshDatabase;

    private const PENUH = ['mahasiswa:baca', 'mahasiswa:tulis'];

    private Prodi $ti;
    private Prodi $tk;

    // setUp() dijalankan sebelum SETIAP test di class ini
    protected function setUp(): void
    {
        parent::setUp();

        $this->ti = Prodi::factory()->create(['prodi' => 'TI', 'ketua_prodi' => 'Ketua TI']);
        $this->tk = Prodi::factory()->create(['prodi' => 'TK', 'ketua_prodi' => 'Ketua TK']);
    }

    private function dataBaru(Prodi $prodi, array $ubah = []): array
    {
        return array_merge([
            'nim'      => '20249999',
            'nama'     => 'Mahasiswa Uji',
            'angkatan' => 2024,
            'prodi'    => $prodi->prodi,
        ], $ubah);
    }

    public function test_tambah_mahasiswa_tanpa_token_ditolak_401(): void
    {
        $this->postJson('/api/v1/mahasiswa', $this->dataBaru($this->ti))
            ->assertUnauthorized();

        $this->assertDatabaseMissing('mahasiswas', ['nim' => '20249999']);
    }

    public function test_admin_bisa_menambah_mahasiswa(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa', $this->dataBaru($this->tk))
            ->assertCreated()
            ->assertHeader('Location', url('/api/v1/mahasiswa/20249999'))
            ->assertJsonPath('data.prodi.kode', 'TK');

        $this->assertDatabaseHas('mahasiswas', [
            'nim'   => '20249999',
            'prodi' => $this->tk->prodi,
        ]);
    }

    public function test_data_tidak_valid_menghasilkan_422(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa', $this->dataBaru($this->ti, [
            'nim'  => '123',
            'nama' => 'X',
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nim', 'nama']);
    }

    public function test_operator_tidak_bisa_menambah_ke_prodi_lain(): void
    {
        Sanctum::actingAs(User::factory()->operator($this->ti)->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa', $this->dataBaru($this->tk))
            ->assertForbidden()
            ->assertJson(['message' => 'Kamu hanya boleh menambah mahasiswa di prodi sendiri.']);

        $this->assertDatabaseMissing('mahasiswas', ['nim' => '20249999']);
    }

    // Regression test untuk celah pindah prodi (Pertemuan 13 Langkah 6)
    public function test_operator_tidak_bisa_memindahkan_mahasiswa_ke_prodi_lain(): void
    {
        $mahasiswa = Mahasiswa::factory()->create([
            'nim'   => '20240001',
            'prodi' => $this->ti->prodi,
        ]);

        Sanctum::actingAs(User::factory()->operator($this->ti)->create(), self::PENUH);

        $this->putJson('/api/v1/mahasiswa/20240001', [
            'nim'      => '20240001',
            'nama'     => $mahasiswa->nama,
            'angkatan' => 2024,
            'prodi'    => $this->tk->prodi,
        ])->assertForbidden();

        // Data di database tidak berubah: tetap di TI
        $this->assertSame($this->ti->prodi, $mahasiswa->fresh()->prodi);
    }

    public function test_operator_tidak_bisa_menghapus_tetapi_admin_bisa(): void
    {
        $mahasiswa = Mahasiswa::factory()->create(['prodi' => $this->ti->prodi]);

        Sanctum::actingAs(User::factory()->operator($this->ti)->create(), self::PENUH);
        $this->deleteJson('/api/v1/mahasiswa/' . $mahasiswa->nim)->assertForbidden();
        $this->assertModelExists($mahasiswa);

        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);
        $this->deleteJson('/api/v1/mahasiswa/' . $mahasiswa->nim)->assertNoContent();
        $this->assertModelMissing($mahasiswa);
    }

    public function test_token_baca_tidak_bisa_menulis_walaupun_milik_admin(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), ['mahasiswa:baca']);

        $this->postJson('/api/v1/mahasiswa', $this->dataBaru($this->ti))
            ->assertForbidden()
            ->assertJson(['message' => 'Token ini tidak punya izin untuk aksi ini.']);
    }
}
