<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Ukm;
use Carbon\Carbon;

class UkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['UKM-01', 'Robotika dan IoT', 'Akademik', 2018],
            ['UKM-02', 'Paduan Suara Mahasiswa', 'Seni', 2015],
            ['UKM-03', 'Futsal', 'Olahraga', 2012],
            ['UKM-04', 'Basket', 'Olahraga', 2013],
            ['UKM-05', 'Kewirausahaan', 'Akademik', 2019],
            ['UKM-06', 'Teater Kampus', 'Seni', 2016],
            ['UKM-07', 'Bakti Sosial', 'Sosial', 2014],
            ['UKM-08', 'Fotografi dan Film', 'Seni', 2017],
        ];
        foreach ($data as [$kode, $nama, $kategori, $tahun]) {
            Ukm::create(['kode' => $kode, 'nama' => $nama, 'kategori' => $kategori, 'tahun_berdiri' => $tahun]);
        }

        for ($n = 1; $n <= 30; $n++) {
            $nim = $n === 1 ? 'D112411116' : '2024' . str_pad($n, 4, '0', STR_PAD_LEFT);
            $mhs = Mahasiswa::find($nim);

            $ukmNo = [(($n - 1) % 8) + 1];
            if ($n % 3 !== 0) {
                $ukmNo[] = (($n * 3) % 8) + 1;
            }
            if ($n % 5 === 0) {
                $ukmNo[] = (($n * 5) % 8) + 1;
            }
            $ukmNo = array_unique($ukmNo);

            $tanggal = Carbon::create(2024, 9, 1)->addDays($n * 7)->toDateString();

            foreach ($ukmNo as $i => $no) {
                $mhs->ukm()->attach($no, [
                    'jabatan' => ($i === 0 && $n <= 8) ? 'ketua' : 'anggota',
                    'bergabung_pada' => $tanggal,
                ]);
            }
        }
    }
}
