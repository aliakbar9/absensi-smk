<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nama',
        'kelas_id',
        'jurusan_id'
    ];

    // Tambahkan ini agar 'nama_siswa' selalu muncul di JSON
    protected $appends = ['nama_siswa'];

    public function getNamaSiswaAttribute()
    {
        return $this->nama;
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }
}
