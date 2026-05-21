<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_libur',
        'tanggal',
        'tanggal_akhir',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_akhir' => 'date',
    ];
}
