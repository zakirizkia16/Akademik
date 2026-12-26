<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DokumenMahasiswaRequest;
use App\Http\Requests\FotoMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MediaMahasiswaController extends Controller
{
    // POST /api/v1/mahasiswa/{nim}/foto (Body: form-data, key foto, type File)
    public function uploadFoto(FotoMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        // Mengganti foto sama dengan mengubah data mahasiswa (prodi tujuan = prodi saat ini)
        Gate::authorize('update', [$mahasiswa, (string) $mahasiswa->prodi]);

        // store(): nama file acak + ekstensi dari isi file, disimpan di storage/app/public/foto-mahasiswa
        $path = $request->file('foto')->store('foto-mahasiswa', 'public');

        // Foto lama dihapus SETELAH foto baru tersimpan agar tidak meninggalkan orphan file
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->foto = $path; // diisi langsung, tidak lewat $fillable
        $mahasiswa->save();

        return new MahasiswaResource($mahasiswa->load('programStudi'));
    }

    // DELETE /api/v1/mahasiswa/{nim}/foto
    public function hapusFoto(Mahasiswa $mahasiswa)
    {
        Gate::authorize('update', [$mahasiswa, (string) $mahasiswa->prodi]);

        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
            $mahasiswa->foto = null;
            $mahasiswa->save();
        }

        return new MahasiswaResource($mahasiswa->load('programStudi'));
    }

    // POST /api/v1/mahasiswa/{nim}/dokumen (Body: form-data, key dokumen, type File)
    public function uploadDokumen(DokumenMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        Gate::authorize('update', [$mahasiswa, (string) $mahasiswa->prodi]);

        // Tanpa nama disk -> disk default (local) = storage/app/private: tidak bisa dibuka lewat URL
        $path = $request->file('dokumen')->store('dokumen-mahasiswa');

        if ($mahasiswa->dokumen) {
            Storage::delete($mahasiswa->dokumen);
        }

        $mahasiswa->dokumen = $path;
        $mahasiswa->save();

        return new MahasiswaResource($mahasiswa->load('programStudi'));
    }

    // GET /api/v1/mahasiswa/{nim}/dokumen -> kirim file PDF hanya untuk user yang berhak
    public function downloadDokumen(Mahasiswa $mahasiswa)
    {
        Gate::authorize('viewDokumen', $mahasiswa);

        if (! $mahasiswa->dokumen || ! Storage::exists($mahasiswa->dokumen)) {
            return response()->json(['message' => 'Mahasiswa ini belum punya dokumen.'], 404);
        }

        // Nama file saat diunduh ditentukan server, bukan nama acak di storage
        return Storage::download($mahasiswa->dokumen, 'dokumen-' . $mahasiswa->nim . '.pdf');
    }
}
