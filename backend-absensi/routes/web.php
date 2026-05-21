<?php

use Illuminate\Support\Facades\Route;

// Import Controller Admin
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\PresensiGuruController;
use App\Http\Controllers\Admin\HolidayController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =======================
// AUTH ADMIN
// =======================

// tampilkan login
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');

// proses login
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');

// logout
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


// =======================
// HALAMAN AWAL
// =======================
Route::get('/', function () {
    return redirect('admin/login');
});


// =======================
// ADMIN AREA (HARUS LOGIN)
// =======================
Route::prefix('admin')->middleware('auth')->group(function () {

    // dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');

    // Profil & Pengaturan
    Route::get('/profile', [AuthController::class, 'profile'])->name('admin.profile');
    Route::get('/settings', [AuthController::class, 'settings'])->name('admin.settings');
    Route::post('/settings/location', [AuthController::class, 'updateSettings'])->name('admin.settings.location');
    Route::post('/settings/account', [AuthController::class, 'updateAccount'])->name('admin.settings.account');

    // redirect /admin → dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // CRUD
    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class);
    Route::post('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::get('siswa/download-template', [SiswaController::class, 'downloadTemplate'])->name('siswa.download-template');
    Route::resource('siswa', SiswaController::class);
    Route::resource('mapel', MataPelajaranController::class);
    Route::resource('user', UserController::class);
    Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
    Route::get('guru/download-template', [GuruController::class, 'downloadTemplate'])->name('guru.download-template');
    Route::resource('guru', GuruController::class);
    Route::resource('holiday', HolidayController::class);
    Route::get('presensi-guru-export', [PresensiGuruController::class, 'export']);
    Route::resource('presensi-guru', PresensiGuruController::class);

    // Monitoring Absensi Guru
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi-export', [AbsensiController::class, 'export'])->name('absensi.export');
    Route::get('/absensi/{id}', [AbsensiController::class, 'show'])->name('absensi.show');
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
});

Route::get('/fix-storage', function () {
    $target = storage_path('app/public');
    $link = public_path('storage');
    if (file_exists($link)) {
        if (is_link($link)) {
            unlink($link);
        } else {
            PHP_OS == 'WINNT' ? exec("rd /s /q \"$link\"") : exec("rm -rf \"$link\"");
        }
    }
    app('files')->link($target, $link);
    return "Link Storage Berhasil Diperbaiki! Silakan hapus route ini kembali.";
});
