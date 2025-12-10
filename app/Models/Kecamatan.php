<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';
    protected $fillable = ['nikec', 'nama_kecamatan'];

    public function desa()
    {
        return $this->hasMany(Desa::class);
    }

    public function penerima()
    {
        return $this->hasMany(PenerimaBansos::class);
    }
}
