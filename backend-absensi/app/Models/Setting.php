<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'latitude',
        'longitude',
        'radius',
        'start_masuk',
        'jam_masuk',
        'end_masuk',
        'start_pulang',
        'jam_pulang',
        'end_pulang'
    ];
}
