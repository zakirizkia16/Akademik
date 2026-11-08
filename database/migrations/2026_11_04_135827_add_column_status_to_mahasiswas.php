<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PENGAMAN: Cek dulu, kalau kolom belum ada baru dibuat
        if (!Schema::hasColumn('mahasiswas', 'status')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->string('status', 10)->default('aktif')->after('angkatan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mahasiswas', 'status')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};