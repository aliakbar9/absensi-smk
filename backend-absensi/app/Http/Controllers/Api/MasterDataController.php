<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;

class MasterDataController extends Controller
{
    // =========================
    // GET JURUSAN
    // =========================
    public function jurusan()
    {
        $data = Jurusan::select('id', 'nama_jurusan')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data jurusan berhasil diambil',
            'data' => $data
        ]);
    }

    // =========================
    // GET KELAS BERDASARKAN JURUSAN
    // =========================
    public function kelas($jurusan_id)
    {
        $data = Kelas::where('jurusan_id', $jurusan_id)
            ->select('id', 'nama_kelas', 'jurusan_id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kelas berhasil diambil',
            'data' => $data
        ]);
    }

    // =========================
    // GET MATA PELAJARAN (FIX)
    // =========================
    public function mapel()
    {
        // Mengambil semua mata pelajaran tanpa filter guru agar muncul semua dulu untuk testing
        $data = MataPelajaran::all();

        return response()->json([
            'success' => true,
            'message' => 'Data mata pelajaran berhasil diambil',
            'data' => $data
        ]);
    }

    // =========================
    // GET SISWA (FILTER)
    // =========================
    public function siswa(Request $request)
    {
        $query = Siswa::query();

        if ($request->kelas_id) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->jurusan_id) {
            $query->where('jurusan_id', $request->jurusan_id);
        }

        $data = $query->select('id', 'nama', 'kelas_id', 'jurusan_id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diambil',
            'data' => $data
        ]);
    }
}
