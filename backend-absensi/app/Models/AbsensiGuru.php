<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiGuru extends Model
{
    protected $fillable = [
        'guru_id', // Berelasi ke tabel users
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan',
        'latitude_masuk',
        'longitude_masuk',
        'latitude_pulang',
        'longitude_pulang',
        'foto_masuk',
        'foto_pulang'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
