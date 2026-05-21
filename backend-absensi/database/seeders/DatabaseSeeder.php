<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data lama untuk menghindari error duplikat (opsional tapi aman)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::table('jurusans')->truncate();
        DB::table('kelas')->truncate();
        DB::table('mata_pelajarans')->truncate();
        DB::table('siswa')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Buat User Guru
        $guruId = DB::table('users')->insertGetId([
            'name' => 'Admin Guru',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buat User Admin Dashboard
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Buat Jurusan
        $rplId = DB::table('jurusans')->insertGetId([
            'nama_jurusan' => 'Rekayasa Perangkat Lunak',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $tkjId = DB::table('jurusans')->insertGetId([
            'nama_jurusan' => 'Teknik Komputer Jaringan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Buat Kelas
        $kelas1Id = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'XII RPL 1',
            'jurusan_id' => $rplId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $kelas3Id = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'XII TKJ 1',
            'jurusan_id' => $tkjId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Buat Mata Pelajaran (PENTING)
        DB::table('mata_pelajarans')->insert([
            ['nama_mata_pelajaran' => 'Pemrograman Mobile', 'guru_id' => $guruId, 'created_at' => now(), 'updated_at' => now()],
            ['nama_mata_pelajaran' => 'Basis Data', 'guru_id' => $guruId, 'created_at' => now(), 'updated_at' => now()],
            ['nama_mata_pelajaran' => 'Matematika', 'guru_id' => $guruId, 'created_at' => now(), 'updated_at' => now()],
            ['nama_mata_pelajaran' => 'Bahasa Indonesia', 'guru_id' => $guruId, 'created_at' => now(), 'updated_at' => now()],
            ['nama_mata_pelajaran' => 'Web Programming', 'guru_id' => $guruId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. Buat Siswa
        DB::table('siswa')->insert([
            [
                'nama' => 'Ahmad Fauzi',
                'nis' => '12345',
                'kelas_id' => $kelas1Id,
                'jurusan_id' => $rplId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'nis' => '12346',
                'kelas_id' => $kelas1Id,
                'jurusan_id' => $rplId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'nis' => '12348',
                'kelas_id' => $kelas3Id,
                'jurusan_id' => $tkjId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
