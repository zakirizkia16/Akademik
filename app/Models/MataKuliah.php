<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    protected $primaryKey = 'kode_mk';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'dosen'];

    public function mahasiswas(): BelongsToMany
    {
        return $this->belongsToMany(Mahasiswa::class, 'krs', 'kode_mk', 'nim', 'kode_mk', 'nim')
            ->using(Nilai::class)
            ->withPivot('nilai');
    }
}
