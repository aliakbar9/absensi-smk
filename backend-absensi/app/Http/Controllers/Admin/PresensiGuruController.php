<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsensiGuru;
use Illuminate\Http\Request;
use App\Exports\PresensiGuruExport;
use Maatwebsite\Excel\Facades\Excel;

class PresensiGuruController extends Controller
{
    public function index()
    {
        // Ambil data presensi hari ini
        $presensi = AbsensiGuru::with('user')
                    ->latest()
                    ->paginate(15);

        return view('admin.presensi_guru.index', compact('presensi'));
    }

    public function export(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $guruId = $request->get('guru_id');

        $fileName = 'rekap-presensi-guru-' . $year . '-' . $month . '.xlsx';

        return Excel::download(new PresensiGuruExport($month, $year, $guruId), $fileName);
    }

    public function destroy($id)
    {
        $presensi = AbsensiGuru::findOrFail($id);
        $presensi->delete();

        return back()->with('success', 'Data presensi berhasil dihapus');
    }
}
