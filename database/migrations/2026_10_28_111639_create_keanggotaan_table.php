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
        Schema::create('keanggotaan', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 12);
            $table->foreignId('ukm_id')->constrained('ukm')->cascadeOnDelete();
            $table->string('jabatan', 30)->default('anggota');
            $table->date('bergabung_pada');
            $table->timestamps();
            $table->foreign('nim')->references('nim')->on('mahasiswas')
            ->cascadeOnDelete()
            ->cascadeOnUpdate();
            $table->unique(['nim', 'ukm_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keanggotaan');
    }
};
