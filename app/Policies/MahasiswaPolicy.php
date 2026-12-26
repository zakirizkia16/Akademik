<?php

namespace App\Policies;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MahasiswaPolicy
{
    /**
     * Dijalankan sebelum method lain. Admin langsung diizinkan; null lanjut ke method di bawah.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    /**
     * Tambah: operator hanya boleh menambah mahasiswa ke prodi-nya sendiri.
     */
    public function create(User $user, string $prodi): Response
    {
        return $user->prodi === $prodi
            ? Response::allow()
            : Response::deny('Kamu hanya boleh menambah mahasiswa di prodi sendiri.');
    }

    /**
     * Ubah: mahasiswa harus berasal dari prodi operator, DAN prodi tujuannya juga prodi operator.
     */
    public function update(User $user, Mahasiswa $mahasiswa, string $prodiBaru): Response
    {
        return $user->prodi === $mahasiswa->prodi && $user->prodi === $prodiBaru
            ? Response::allow()
            : Response::deny('Kamu hanya boleh mengubah mahasiswa di prodi sendiri.');
    }

    /**
     * Hapus: hanya admin (admin sudah lolos lewat before()).
     */
    public function delete(User $user, Mahasiswa $mahasiswa): Response
    {
        return Response::deny('Hanya admin yang boleh menghapus mahasiswa.');
    }

    public function viewDokumen(User $user, Mahasiswa $mahasiswa): Response
    {
        return $user->prodi === $mahasiswa->prodi
            ? Response::allow()
            : Response::deny('Kamu hanya boleh melihat dokumen mahasiswa prodi sendiri.');
    }
}
