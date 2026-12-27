<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;
    protected $primaryKey = 'nim';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['nim', 'nama', 'angkatan', 'prodi'];

    public function getRouteKeyName(): string
    {
        return 'nim'; // /mahasiswa/D112411116
    }

    // dinamai programStudi karena prodi sudah dipakai sebagai nama kolom
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi', 'prodi');
    }

    public function matkuls(): BelongsToMany
    {
        return $this->belongsToMany(MataKuliah::class, 'krs', 'nim', 'kode_mk', 'nim', 'kode_mk')
            ->using(Nilai::class)
            ->withPivot('nilai');
    }

    public function krsPertama(): HasOne
    {
        return $this->hasOne(Krs::class, 'nim', 'nim');
    }

    protected function ipk(): Attribute
    {
        return Attribute::get(function () {
            // ambil hanya matkul yang nilainya sudah ada
            $dinilai = $this->matkuls->filter(fn($mk) => $mk->pivot->nilai !== null);
            $sks = $dinilai->sum('sks');

            // TODO: kalau $sks 0 kembalikan null,
            // kalau tidak: round(total(bobot * sks) / $sks, 2)
            return $sks ? round($dinilai->sum(fn($mk) => $mk->pivot->bobot * $mk->sks) / $sks, 2) : null;
        });
    }
    #[Scope]
    protected function cari(Builder $query, ?string $kata): void
    {
        if ($kata) {
            $query->where('nama', 'like', "%{$kata}%");
        }
    }

    #[Scope]
    protected function denganNilai(Builder $query): void
    {
        $query->withCount('matkuls')
            ->withAvg('matkuls as rata_nilai', 'krs.nilai');
    }

    #[Scope]
    protected function diProdi(Builder $query, ?string $kode): void
    {
        if ($kode) {
            $query->where('prodi', $kode);
        }
    }

    #[Scope]
    protected function berprestasi(Builder $query, int $batas = 80): void
    {
        $query->denganNilai()->having('rata_nilai', '>=', $batas);
    }

    public function ukm(): BelongsToMany
    {
        return $this->belongsToMany(Ukm::class, 'keanggotaan', 'nim', 'ukm_id', 'nim', 'id')
            ->withPivot('jabatan', 'bergabung_pada')
            ->withTimestamps();
    }

    #[Scope]
    protected function rangkapUkm(Builder $query): void
    {
        $query->has('ukm', '>=', 2);
    }
    
    protected static function booted(): void
    {
        static::deleted(function (Mahasiswa $mahasiswa) {
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }

            if ($mahasiswa->dokumen) {
                Storage::delete($mahasiswa->dokumen);
            }
        });
    }
}
