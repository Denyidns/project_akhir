<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tugas extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'mata_kuliah_id',
        'due_date',
        'user_id',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }
}
