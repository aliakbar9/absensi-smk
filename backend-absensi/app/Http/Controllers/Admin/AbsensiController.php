<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use App\Exports\AbsensiSiswaExport;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiController extends Controller
{
    public function index()
    {
        // Ambil data absensi terbaru, relasikan dengan user (guru), kelas, dan mapel
        $absensi = Absensi::with(['user', 'kelas', 'mata_pelajaran'])
                    ->latest()
                    ->paginate(10);

        return view('admin.absensi.index', compact('absensi'));
    }

    public function export(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        $fileName = 'rekap-absensi-siswa-' . $year . '-' . $month . '.xlsx';

        return Excel::download(new AbsensiSiswaExport($month, $year), $fileName);
    }

    public function show($id)
    {
        $absensi = Absensi::with(['user', 'kelas', 'mata_pelajaran', 'details.siswa'])->findOrFail($id);
        return view('admin.absensi.show', compact('absensi'));
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil dihapus');
    }
}
