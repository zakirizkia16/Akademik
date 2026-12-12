<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment(['local', 'testing'])) {
            User::firstOrCreate(['email' => 'zaki@akademik.test'], ['name' => 'Zaki Rizkia', 'password' => 'rahasia123']);
        }
    }
}
