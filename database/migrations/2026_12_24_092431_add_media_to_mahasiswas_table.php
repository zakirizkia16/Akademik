<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            // Yang disimpan di database hanya path file, bukan isi biner file
            $table->string('foto')->nullable()->after('status');     // disk public: boleh diakses lewat URL
            $table->string('dokumen')->nullable()->after('foto');    // disk local (private): hanya lewat API
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropColumn(['foto', 'dokumen']);
        });
    }
};
