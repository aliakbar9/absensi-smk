<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID guru pertama (Admin Guru)
        $guru = DB::table('users')->where('role', 'guru')->first();

        if ($guru) {
            DB::table('mata_pelajarans')->insert([
                ['nama_mata_pelajaran' => 'Pemrograman Mobile', 'guru_id' => $guru->id, 'created_at' => now()],
                ['nama_mata_pelajaran' => 'Basis Data', 'guru_id' => $guru->id, 'created_at' => now()],
                ['nama_mata_pelajaran' => 'Matematika', 'guru_id' => $guru->id, 'created_at' => now()],
                ['nama_mata_pelajaran' => 'Bahasa Indonesia', 'guru_id' => $guru->id, 'created_at' => now()],
            ]);
            $this->command->info('Data Mata Pelajaran berhasil dimasukkan!');
        } else {
            $this->command->error('Gagal: Data Guru tidak ditemukan. Silakan jalankan seeder utama dulu.');
        }
    }
}
