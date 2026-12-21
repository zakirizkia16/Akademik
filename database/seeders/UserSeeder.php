<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment(['local', 'testing'])) {
            // updateOrCreate: aman dijalankan ulang tanpa duplikasi email
            User::updateOrCreate(['email' => 'zaki@akademik.test'], [
                'name' => 'Zaki Rizkia',
                'password' => 'rahasia123',
                'role' => 'admin',
                'prodi' => null,
            ]);

            User::updateOrCreate(['email' => 'operator.ti@akademik.test'], [
                'name' => 'Operator TI',
                'password' => 'rahasia123',
                'role' => 'operator',
                'prodi' => 'TI',
            ]);
        }
    }
}
