<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    protected $table = 'pelatihans';
    protected $primaryKey = 'id_pelatihan';

    protected $fillable = [
        'gambar', 'tema', 'mentor', 'platform', 'waktu',
        'deskripsi', 'materi', 'manfaat',
    ];

    protected $casts = ['waktu' => 'datetime'];
}