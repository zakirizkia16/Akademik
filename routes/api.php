<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MataKuliahController;
use App\Http\Controllers\Api\MediaMahasiswaController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::apiResource('mahasiswa', MahasiswaController::class)->only(['index', 'show']);
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);

        // Daftar user: hanya admin (Gate kelola-user)
        Route::get('users', fn () => [
            'data' => User::with('programStudi:prodi,ketua_prodi')
                ->get(['id', 'name', 'email', 'role', 'prodi']),
        ])->middleware('can:kelola-user');

        // Menulis data mahasiswa: token wajib punya ability mahasiswa:tulis, lalu policy memeriksa user-nya
        Route::apiResource('mahasiswa', MahasiswaController::class)
            ->only(['store', 'update', 'destroy'])
            ->middleware('abilities:mahasiswa:tulis');

                // Media mahasiswa (P14). Upload memakai POST karena PHP hanya membaca multipart/form-data pada POST
        Route::post('mahasiswa/{mahasiswa}/foto', [MediaMahasiswaController::class, 'uploadFoto'])
            ->middleware('abilities:mahasiswa:tulis');
        Route::delete('mahasiswa/{mahasiswa}/foto', [MediaMahasiswaController::class, 'hapusFoto'])
            ->middleware('abilities:mahasiswa:tulis');
        Route::post('mahasiswa/{mahasiswa}/dokumen', [MediaMahasiswaController::class, 'uploadDokumen'])
            ->middleware('abilities:mahasiswa:tulis');

        // Download dokumen private: cukup token sah (token baca juga bisa), lalu diperiksa policy viewDokumen
        Route::get('mahasiswa/{mahasiswa}/dokumen', [MediaMahasiswaController::class, 'downloadDokumen']);

    });
    Route::get('mahasiswa/{mahasiswa}/transkrip', [MahasiswaController::class, 'transkrip']);
});

// Route::apiResource('matkul', MataKuliahController::class)->only(['index', 'show', 'store']);
