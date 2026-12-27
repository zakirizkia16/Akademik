<?php

namespace Tests\Unit;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Policies\MahasiswaPolicy;
use PHPUnit\Framework\TestCase;

// Unit test: memanggil class MahasiswaPolicy langsung (tanpa HTTP, database, maupun route)
class MahasiswaPolicyTest extends TestCase
{
    public function test_before_mengizinkan_admin_dan_meneruskan_operator(): void
    {
        $policy = new MahasiswaPolicy();

        $this->assertTrue($policy->before(new User(['role' => 'admin']), 'delete'));
        $this->assertNull($policy->before(new User(['role' => 'operator', 'prodi' => 'TI']), 'delete'));
    }

    public function test_operator_hanya_boleh_mengubah_bila_prodi_lama_dan_baru_miliknya(): void
    {
        $policy      = new MahasiswaPolicy();
        $operatorTi  = new User(['role' => 'operator', 'prodi' => 'TI']);
        $mahasiswaTi = new Mahasiswa(['prodi' => 'TI']);

        $this->assertTrue($policy->update($operatorTi, $mahasiswaTi, 'TI')->allowed());                // tetap di TI
        $this->assertTrue($policy->update($operatorTi, $mahasiswaTi, 'TK')->denied());                 // dipindah ke TK
        $this->assertTrue($policy->update($operatorTi, new Mahasiswa(['prodi' => 'TK']), 'TK')->denied()); // milik TK
    }

    public function test_operator_tanpa_prodi_tidak_boleh_menambah_apa_pun(): void
    {
        $baru = new User(['role' => 'operator', 'prodi' => null]); // default role: least privilege

        $this->assertTrue((new MahasiswaPolicy())->create($baru, 'TI')->denied());
    }
}
