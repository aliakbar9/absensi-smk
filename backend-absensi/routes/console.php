<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// JADWAL PENGHAPUSAN RIWAYAT OTOMATIS
// Berjalan setiap akhir bulan jam 23:59
Schedule::call(function () {
    $lastMonth = Carbon::now()->subMonth()->endOfMonth();

    // 1. Hapus Riwayat Guru yang sudah lewat bulan ini
    DB::table('absensi_gurus')->where('tanggal', '<=', $lastMonth)->delete();

    // 2. Hapus Riwayat Siswa yang sudah lewat bulan ini
    DB::table('absensis')->where('tanggal', '<=', $lastMonth)->delete();

    // 3. Opsional: Bersihkan folder foto (Hanya foto lama)
    // Anda bisa menambahkan logika Storage::delete jika ingin menghapus file fisik foto

    \Log::info("Pembersihan riwayat bulanan berhasil dijalankan pada: " . now());
})->monthlyOn(Carbon::now()->endOfMonth()->day, '23:59');
