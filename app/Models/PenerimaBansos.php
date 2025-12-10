<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaBansos extends Model
{
    protected $table = 'penerima_bansos';

    protected $fillable = [
        'nik',
        'nama',
        'kecamatan',
        'desa',
        'jenis_bantuan',
        'status',
    ];

    // public function kecamatan()
    // {
    //     return $this->belongsTo(Kecamatan::class);
    // }

    // public function desa()
    // {
    //     return $this->belongsTo(Desa::class);
    // }
}
