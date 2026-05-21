<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\AbsensiDetailController;
use App\Http\Controllers\Api\PresensiGuruController;
use App\Http\Controllers\Api\AdminController;

// LOGIN & RESET PASSWORD
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// JALUR KHUSUS AMBIL GAMBAR (SULUSI 403)
Route::get('/get-foto/{filename}', [PresensiGuruController::class, 'getFoto'])->where('filename', '.*');

Route::middleware('auth:sanctum')->group(function () {
    // DATA USER & PROFILE
    Route::get('/user', function (Request $request) {
        $user = $request->user()->load('guru');
        return response()->json(['success' => true, 'data' => $user]);
    });
    Route::post('/user/update-password', [AuthController::class, 'updatePassword']);
    Route::post('/user/update-status', [AuthController::class, 'updateStatus']);
    Route::post('/user/update-photo', [AuthController::class, 'updatePhoto']);
    Route::post('/user/update-profile', [AuthController::class, 'updateProfile']);

    // PRESENSI GURU (MASUK/PULANG/IZIN)
    Route::get('/presensi-guru/config', [PresensiGuruController::class, 'getConfig']);
    Route::get('/history-guru', [PresensiGuruController::class, 'history']);
    Route::get('/download-report', [PresensiGuruController::class, 'downloadReport']);
    Route::post('/presensi-guru', [PresensiGuruController::class, 'store']);
    Route::post('/presensi-guru/pulang', [PresensiGuruController::class, 'pulang']);

    // ABSENSI SISWA
    Route::post('/absensi', [AbsensiController::class, 'store']);
    Route::get('/absensi/{id}', [AbsensiController::class, 'show']);

    // MASTER DATA
    Route::get('/jurusan', [MasterDataController::class, 'jurusan']);
    Route::get('/kelas/{jurusan_id}', [MasterDataController::class, 'kelas']);
    Route::get('/mapel', [MasterDataController::class, 'mapel']);
    Route::get('/siswa', [MasterDataController::class, 'siswa']);

    // ADMIN STATS & SETTINGS
    Route::get('/admin/stats', [AdminController::class, 'getStats']);
    Route::post('/admin/update-setting', [AdminController::class, 'updateSetting']);
    Route::get('/admin/holidays', [AdminController::class, 'getHolidays']);
    Route::post('/admin/holidays', [AdminController::class, 'storeHoliday']);
    Route::delete('/admin/holidays/{id}', [AdminController::class, 'destroyHoliday']);
});
