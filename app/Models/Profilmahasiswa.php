<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profilmahasiswa extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'jurusan',
        'angkatan',
        'alamat',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataKuliahs()
    {
        return $this->belongsToMany(MataKuliah::class, 'krs');
    }
}
