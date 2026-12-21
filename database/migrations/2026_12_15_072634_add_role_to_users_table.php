<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role user: 'admin' boleh semua, 'operator' hanya prodi-nya. Default operator (least privilege)
            $table->string('role', 20)->default('operator')->after('email');
            // Prodi yang dikelola operator (misal 'TI'); null untuk admin
            $table->string('prodi', 10)->nullable()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['prodi', 'role']);
        });
    }
};
