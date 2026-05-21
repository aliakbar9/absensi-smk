<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\AbsensiGuru;
use App\Models\Absensi;
use Carbon\Carbon;

use App\Models\Setting;
use App\Models\Holiday;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getStats()
    {
        $today = Carbon::today();
        $todayStr = $today->toDateString();

        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();

        // Statistik Kehadiran Guru Hari Ini
        $guruHadir = AbsensiGuru::where('tanggal', $todayStr)->where('status', 'hadir')->count();
        $guruIzin = AbsensiGuru::where('tanggal', $todayStr)->whereIn('status', ['izin', 'sakit'])->count();

        // Cek apakah hari ini libur (Sabtu/Minggu atau terdaftar di tabel holidays)
        $isWeekend = $today->isWeekend();
        $holiday = Holiday::where(function($query) use ($todayStr) {
            $query->where('tanggal', $todayStr)
                  ->orWhere(function($q) use ($todayStr) {
                      $q->whereNotNull('tanggal_akhir')
                        ->where('tanggal', '<=', $todayStr)
                        ->where('tanggal_akhir', '>=', $todayStr);
                  });
        })->first();
        $isHoliday = $isWeekend || $holiday != null;
        $holidayName = $holiday ? $holiday->nama_libur : ($isWeekend ? 'Akhir Pekan' : null);

        return response()->json([
            'success' => true,
            'data' => [
                'total_siswa' => $totalSiswa,
                'total_guru' => $totalGuru,
                'guru_hadir' => $guruHadir,
                'guru_izin' => $guruIzin,
                'is_holiday' => $isHoliday,
                'holiday_name' => $holidayName
            ]
        ]);
    }

    public function getHolidays()
    {
        $holidays = Holiday::orderBy('tanggal', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $holidays
        ]);
    }

    public function storeHoliday(Request $request)
    {
        $request->validate([
            'nama_libur' => 'required|string',
            'tanggal' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal',
            'keterangan' => 'nullable|string',
        ]);

        $holiday = Holiday::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Hari libur berhasil ditambahkan',
            'data' => $holiday
        ]);
    }

    public function destroyHoliday($id)
    {
        $holiday = Holiday::find($id);
        if (!$holiday) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $holiday->delete();
        return response()->json(['success' => true, 'message' => 'Hari libur berhasil dihapus']);
    }

    public function updateSetting(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'radius' => 'required|numeric',
            'start_masuk' => 'required',
            'jam_masuk' => 'required',
            'end_masuk' => 'required',
            'start_pulang' => 'required',
            'jam_pulang' => 'required',
            'end_pulang' => 'required',
        ]);

        $setting = Setting::first();
        if (!$setting) {
            $setting = new Setting();
        }

        $setting->fill($request->all());
        $setting->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil diperbarui',
            'data' => $setting
        ]);
    }
}
