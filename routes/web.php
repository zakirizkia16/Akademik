<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';

Route::get('/uji-blade', [App\Http\Controllers\UjiBladeController::class, 'index']);

use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->middleware('throttle:pendaftaran');
Route::get('/cek-nim', [MahasiswaController::class, 'cekNim'])->middleware('throttle:cek-nim');
Route::get('/mahasiswa/{mahasiswa}/ubah', [MahasiswaController::class, 'edit']);
Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy']);



Route::get('/beranda', [App\Http\Controllers\AkademikController::class, 'beranda']);
Route::get('/prodi', [App\Http\Controllers\AkademikController::class, 'prodi']);
Route::get('/dosen', [App\Http\Controllers\AkademikController::class, 'dosen']);
Route::get('/mahasiswa', [App\Http\Controllers\AkademikController::class, 'mahasiswa']);

use App\Http\Controllers\AkademikController;

Route::get('/mahasiswa/{mahasiswa}', [AkademikController::class, 'mahasiswaShow']);
Route::get('/matkul', [AkademikController::class, 'matkul']);


Route::view('/percobaan', 'percobaan', [
    'nama'    => 'Zaki Rizkia',
    'catatan' => '<script>document.body.style.background="tomato"</script>Mahasiswa aktif',
    'matkul'  => [['nama' => 'Pemrograman Web 2', 'sks' => 3]],
]);

Route::get('/kantin', [App\Http\Controllers\KantinController::class, 'index']);
Route::get('/kantin/tentang', [App\Http\Controllers\KantinController::class, 'tentang']);
Route::get('/kantin/kosong', [App\Http\Controllers\KantinController::class, 'kosong']);


use App\Models\Prodi;
use App\Models\Mahasiswa;
use App\Models\Barang;

Route::get('/uji', function () {
    return Barang::count();
});

use App\Http\Controllers\LabController;

Route::get('/lab', [LabController::class, 'index']);
Route::get('/lab/{alat}', [LabController::class, 'show']);

use App\Http\Controllers\UkmController;

Route::get('/ukm', [UkmController::class, 'index']);
Route::get('/ukm/{ukm}', [UkmController::class, 'show']);
