<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';
    protected $primaryKey = null; // kunci gabungan (nim, kode_mk) tidak didukung Eloquent
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['nim', 'kode_mk', 'nilai'];
}
