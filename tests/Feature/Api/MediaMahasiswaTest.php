<?php

namespace Tests\Feature\Api;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MediaMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private const PENUH = ['mahasiswa:baca', 'mahasiswa:tulis'];

    private Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        // Storage::fake: disk diganti folder sementara agar storage/app asli tidak tersentuh
        Storage::fake('public');
        Storage::fake('local');

        $this->mahasiswa = Mahasiswa::factory()->create(['nim' => '20240001']);
    }

    public function test_upload_foto_menyimpan_file_dan_mengisi_foto_url(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        // File gambar palsu 400 x 400 piksel dibuat di memori oleh Laravel
        $response = $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('foto-saya.jpg', 400, 400),
        ]);

        $path = $this->mahasiswa->fresh()->foto;

        $response->assertOk()
            ->assertJsonPath('data.foto_url', Storage::disk('public')->url($path));

        Storage::disk('public')->assertExists($path);
        $this->assertStringStartsWith('foto-mahasiswa/', $path);
    }

    public function test_ganti_foto_menghapus_file_lama(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('a.jpg', 400, 400),
        ]);
        $lama = $this->mahasiswa->fresh()->foto;

        $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('b.png', 400, 400),
        ]);
        $baru = $this->mahasiswa->fresh()->foto;

        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_file_yang_tidak_sesuai_rule_ditolak_422(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $kasus = [
            'tanpa file'    => [null, 'Foto wajib dikirim (form-data, key foto, type File).'],
            'PDF'           => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'), 'Foto harus berupa file gambar.'],
            'terlalu besar' => [UploadedFile::fake()->image('besar.jpg', 400, 400)->size(2000), 'Ukuran foto maksimal 1 MB (1024 KB).'],
            'terlalu kecil' => [UploadedFile::fake()->image('kecil.png', 120, 120), 'Foto minimal 200 x 200 piksel.'],
        ];

        foreach ($kasus as [$file, $message]) {
            $this->postJson('/api/v1/mahasiswa/20240001/foto', ['foto' => $file])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['foto' => $message]);
        }

        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_operator_tidak_bisa_upload_foto_mahasiswa_prodi_lain(): void
    {
        $prodiLain = Prodi::factory()->create();
        Sanctum::actingAs(User::factory()->operator($prodiLain)->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('a.jpg', 400, 400),
        ])->assertForbidden();

        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_dokumen_private_hanya_bisa_diambil_lewat_endpoint_dengan_token(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa/20240001/dokumen', [
            'dokumen' => UploadedFile::fake()->create('dokumen-saya.pdf', 100, 'application/pdf'),
        ])->assertOk()->assertJsonPath('data.punya_dokumen', true);

        // Tersimpan di disk local (private), bukan di disk public
        Storage::disk('local')->assertExists($this->mahasiswa->fresh()->dokumen);
        $this->assertCount(0, Storage::disk('public')->allFiles());

        $this->get('/api/v1/mahasiswa/20240001/dokumen')
            ->assertDownload('dokumen-20240001.pdf');
    }

    public function test_hapus_mahasiswa_ikut_menghapus_file_miliknya(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), self::PENUH);

        $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('a.jpg', 400, 400),
        ]);
        $this->postJson('/api/v1/mahasiswa/20240001/dokumen', [
            'dokumen' => UploadedFile::fake()->create('d.pdf', 50, 'application/pdf'),
        ]);

        $mahasiswa = $this->mahasiswa->fresh();

        $this->deleteJson('/api/v1/mahasiswa/20240001')->assertNoContent();

        Storage::disk('public')->assertMissing($mahasiswa->foto);
        Storage::disk('local')->assertMissing($mahasiswa->dokumen);
    }

    public function test_hapus_foto_mengosongkan_foto_url_dan_menghapus_file(): void
    {
        Sanctum::actingAs(
            User::factory()->admin()->create(),
            self::PENUH
        );

        // Arrange
        $this->postJson('/api/v1/mahasiswa/20240001/foto', [
            'foto' => UploadedFile::fake()->image('hapus.jpg', 400, 400),
        ])->assertOk();

        $path = $this->mahasiswa->fresh()->foto;

        Storage::disk('public')->assertExists($path);

        // Act
        $this->deleteJson('/api/v1/mahasiswa/20240001/foto')
            ->assertOk()
            ->assertJsonPath('data.foto_url', null);

        // Assert
        $this->assertNull($this->mahasiswa->fresh()->foto);

        Storage::disk('public')->assertMissing($path);
    }
}
