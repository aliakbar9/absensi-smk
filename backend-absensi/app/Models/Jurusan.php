<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';

    protected $fillable = [
        'nama_jurusan'
    ];

    // relasi ke kelas (1 jurusan punya banyak kelas)
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }
}
