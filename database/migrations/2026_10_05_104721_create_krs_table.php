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
        Schema::create('krs', function (Blueprint $table) {
            $table->string('nim', 12);
            $table->string('kode_mk', 10);
            $table->unsignedTinyInteger('nilai')->nullable();

            $table->primary(['nim', 'kode_mk']);
            $table->foreign('nim')->references('nim')->on('mahasiswas')
            ->cascadeOnUpdate();
            $table->foreign('kode_mk')->references('kode_mk')->on('mata_kuliahs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
