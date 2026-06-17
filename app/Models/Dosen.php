<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'nama',
        'nidn',
        'email',
        'phone',
        'alamat',
    ];

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class);
    }
}
