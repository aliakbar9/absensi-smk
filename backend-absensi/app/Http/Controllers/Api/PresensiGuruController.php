<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AbsensiGuru;
use App\Models\Absensi;
use App\Models\Setting;
use App\Models\Holiday;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PresensiGuruController extends Controller
{
    public function getConfig()
    {
        $setting = Setting::first();
        $today = Carbon::today();
        $userId = auth()->id();

        // Cek status presensi hari ini
        $presensiToday = AbsensiGuru::where('guru_id', $userId)
                        ->where('tanggal', $today->toDateString())
                        ->first();

        // Cek apakah hari ini Minggu (0 = Sunday)
        $isSunday = $today->dayOfWeek === Carbon::SUNDAY;

        // Cari di tabel holidays. Sekarang mendukung rentang tanggal (tanggal s/d tanggal_akhir)
        $holiday = Holiday::where(function($query) use ($today) {
            $query->where('tanggal', $today->toDateString())
                  ->orWhere(function($q) use ($today) {
                      $q->whereNotNull('tanggal_akhir')
                        ->where('tanggal', '<=', $today->toDateString())
                        ->where('tanggal_akhir', '>=', $today->toDateString());
                  });
        })->first();

        // Hari libur adalah hari Minggu ATAU hari yang didaftarkan admin di tabel holidays
        $isHoliday = $isSunday || $holiday != null;
        $holidayName = $holiday ? $holiday->nama_libur : ($isSunday ? 'Hari Minggu (Libur)' : null);

        return response()->json([
            'success' => true,
            'data' => $setting,
            'is_holiday' => $isHoliday,
            'holiday_name' => $holidayName,
            'already_absent' => $presensiToday ? true : false,
            'already_pulang' => ($presensiToday && $presensiToday->jam_pulang) ? true : false,
            'jam_masuk' => $presensiToday ? substr($presensiToday->jam_masuk, 0, 5) : null,
            'jam_pulang' => ($presensiToday && $presensiToday->jam_pulang) ? substr($presensiToday->jam_pulang, 0, 5) : null,
            'server_time' => Carbon::now()->toIso8601String(),
        ]);
    }

    public function history()
    {
        try {
            $userId = auth()->id();

            // 1. Ambil Riwayat Presensi Guru
            $historyGuru = AbsensiGuru::where('guru_id', $userId)
                        ->orderBy('tanggal', 'desc')
                        ->get();

            // 2. Ambil Riwayat Absensi Siswa (Gunakan try-catch kecil agar jika relasi error, history guru tetap muncul)
            $historySiswa = [];
            try {
                $historySiswa = Absensi::with(['kelas', 'mata_pelajaran'])
                            ->where('user_id', $userId)
                            ->orderBy('tanggal', 'desc')
                            ->get();
            } catch (\Exception $e) {
                // Jika error (misal relasi kelas/mapel tidak ada), biarkan kosong
            }

            $events = [];

            // Gabungkan data presensi guru
            foreach ($historyGuru as $item) {
                // Pastikan format tipe
                $tipeText = 'Masuk';
                if ($item->status == 'izin') $tipeText = 'Izin';
                if ($item->status == 'sakit') $tipeText = 'Sakit';

                $events[] = [
                    'id' => $item->id,
                    'tipe' => $tipeText,
                    'tanggal' => $item->tanggal,
                    'jam' => $item->jam_masuk ?? '--:--',
                    'status' => $item->status,
                    'keterangan' => $item->keterangan ?? 'Presensi Mandiri',
                    'foto' => $item->foto_masuk,
                    'lat' => $item->latitude_masuk,
                    'long' => $item->longitude_masuk,
                ];

                if ($item->jam_pulang) {
                    $events[] = [
                        'id' => $item->id,
                        'tipe' => 'Pulang',
                        'tanggal' => $item->tanggal,
                        'jam' => $item->jam_pulang,
                        'status' => 'hadir',
                        'keterangan' => 'Selesai Tugas',
                        'foto' => $item->foto_pulang,
                        'lat' => $item->latitude_pulang,
                        'long' => $item->longitude_pulang,
                    ];
                }
            }

            // Gabungkan data absensi siswa
            foreach ($historySiswa as $item) {
                $events[] = [
                    'id' => $item->id,
                    'tipe' => 'Absensi Siswa',
                    'tanggal' => $item->tanggal,
                    'jam' => $item->created_at ? $item->created_at->format('H:i') : '--:--',
                    'status' => 'success',
                    'keterangan' => "Kelas: " . ($item->kelas->nama_kelas ?? '-') . " (" . ($item->mata_pelajaran->nama_mata_pelajaran ?? '-') . ")",
                    'foto' => null,
                    'lat' => null,
                    'long' => null,
                ];
            }

            // Urutkan
            usort($events, function($a, $b) {
                return strcmp($b['tanggal'] . $b['jam'], $a['tanggal'] . $a['jam']);
            });

            return response()->json([
                'success' => true,
                'data' => $events
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat: ' . $e->getMessage()
            ], 500);
        }
    }


    private function isTimeInRange($start, $end)
    {
        $now = Carbon::now();
        $startTime = Carbon::parse($start);
        $endTime = Carbon::parse($end);

        if ($endTime->lt($startTime)) {
            // Jika waktu selesai lebih kecil dari waktu mulai (berarti lewat tengah malam)
            // Contoh: Mulai 22:00, Selesai 01:00
            return $now->gte($startTime) || $now->lte($endTime);
        }

        return $now->between($startTime, $endTime);
    }

    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg',
            'keterangan' => 'nullable|string',
        ]);

        $setting = Setting::first();
        $today = Carbon::today()->toDateString();
        $user = auth()->user();

        // 1. CEK DOUBLE DATA (Jika sudah ada data hari ini, TOLAK)
        $cek = AbsensiGuru::where('guru_id', $user->id)
                          ->where('tanggal', $today)
                          ->first();

        if ($cek) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi hari ini (Status: ' . $cek->status . ')'
            ], 400);
        }

        $statusAbsen = $request->status;

        // 2. LOGIKA KHUSUS HADIR (Cek Lokasi & Jam)
        if ($request->status == 'hadir') {
            if (!$setting) {
                return response()->json(['success' => false, 'message' => 'Pengaturan presensi belum diatur admin'], 400);
            }

            if (!$this->isTimeInRange($setting->start_masuk, $setting->end_masuk)) {
                return response()->json(['success' => false, 'message' => 'Sesi presensi masuk sedang ditutup'], 400);
            }

            // OTOMATIS JADI TERLAMBAT JIKA LEWAT JAM MASUK
            $jamMasukPatokan = Carbon::parse($setting->jam_masuk);
            if (Carbon::now()->gt($jamMasukPatokan)) {
                $statusAbsen = 'terlambat';
            }

            if (!$request->latitude || !$request->longitude) {
                return response()->json(['success' => false, 'message' => 'Lokasi tidak terdeteksi'], 400);
            }

            $jarak = $this->calculateDistance($request->latitude, $request->longitude, $setting->latitude, $setting->longitude);
            if ($jarak > $setting->radius) {
                return response()->json(['success' => false, 'message' => 'Anda berada di luar radius sekolah!'], 400);
            }
        }

        // 3. PROSES SIMPAN DATA
        $data = [
            'guru_id' => $user->id,
            'tanggal' => $today,
            'status' => $statusAbsen,
            'keterangan' => $request->keterangan
        ];

        if ($request->status == 'hadir') {
            $data['jam_masuk'] = Carbon::now()->toTimeString();
            $data['latitude_masuk'] = $request->latitude;
            $data['longitude_masuk'] = $request->longitude;
        }

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $prefix = $request->status == 'hadir' ? 'masuk_' : ($request->status . '_');
            $filename = $prefix . time() . '.' . $file->getClientOriginalExtension();

            // Simpan ke storage public/presensi
            $file->storeAs('presensi', $filename, 'public');

            // Simpan nama file ke kolom foto_masuk (karena tabel kita menggunakan foto_masuk & foto_pulang)
            $data['foto_masuk'] = $filename;
        }

        $presensi = AbsensiGuru::create($data);
        return response()->json(['success' => true, 'message' => 'Berhasil melakukan presensi', 'data' => $presensi]);
    }

    public function pulang(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $setting = Setting::first();
        if (!$setting) {
            return response()->json(['success' => false, 'message' => 'Pengaturan presensi belum diatur admin'], 400);
        }

        // Cek apakah sekarang masuk dalam rentang jam pulang (Mendukung lewat tengah malam)
        if (!$this->isTimeInRange($setting->start_pulang, $setting->end_pulang)) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi presensi pulang sedang ditutup (Jadwal: ' . $setting->start_pulang . ' - ' . $setting->end_pulang . ')'
            ], 400);
        }

        $jarak = $this->calculateDistance($request->latitude, $request->longitude, $setting->latitude, $setting->longitude);
        if ($jarak > $setting->radius) {
            return response()->json(['success' => false, 'message' => 'Di luar radius!'], 400);
        }

        $presensi = AbsensiGuru::where('guru_id', auth()->id())
                    ->where('tanggal', Carbon::today()->toDateString())
                    ->first();

        if (!$presensi) {
            return response()->json(['success' => false, 'message' => 'Belum absen masuk hari ini'], 400);
        }

        if ($presensi->jam_pulang) {
            return response()->json(['success' => false, 'message' => 'Sudah melakukan absen pulang'], 400);
        }

        $updateData = [
            'jam_pulang' => Carbon::now()->toTimeString(),
            'latitude_pulang' => $request->latitude,
            'longitude_pulang' => $request->longitude,
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'pulang_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('presensi', $filename, 'public');
            $updateData['foto_pulang'] = $filename;
        }

        $presensi->update($updateData);
        return response()->json(['success' => true, 'message' => 'Berhasil absen pulang']);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist); $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        return ($miles * 1.609344) * 1000;
    }

    public function downloadReport(Request $request)
    {
        $guruId = auth()->id();
        return response()->json(['success' => true, 'url' => url("admin/presensi-guru-export?guru_id=$guruId")]);
    }

    public function getFoto($filename)
    {
        // Cari di folder presensi, profile, atau root public
        $paths = [
            storage_path('app/public/presensi/' . $filename),
            storage_path('app/public/profile/' . $filename),
            storage_path('app/public/' . $filename),
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                $file = file_get_contents($path);
                $type = mime_content_type($path);
                return response($file)->header('Content-Type', $type);
            }
        }

        return response()->json(['message' => 'File tidak ditemukan'], 404);
    }
}
