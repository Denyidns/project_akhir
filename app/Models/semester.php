<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class semester extends Model
{
    protected $fillable = [
        'nama',
        'tahun',
        'aktif',
    ];

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class);
    }
}
