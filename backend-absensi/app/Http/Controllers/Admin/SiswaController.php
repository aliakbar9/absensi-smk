<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas.jurusan')->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        return view('admin.siswa.create', compact('kelas', 'jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama' => 'required',
            'kelas_id' => 'required',
            'jurusan_id' => 'required'
        ]);

        Siswa::create($request->all());

        return redirect('/admin/siswa')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();

        return view('admin.siswa.edit', compact('siswa', 'kelas', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:siswa,nis,'.$id,
            'nama' => 'required',
            'kelas_id' => 'required',
            'jurusan_id' => 'required'
        ]);

        $siswa->update($request->all());

        return redirect('/admin/siswa')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Siswa::destroy($id);

        return redirect('/admin/siswa')->with('success', 'Data berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new SiswaImport, $request->file('file'));

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil diimport');
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_siswa.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['nis', 'nama', 'kelas', 'jurusan']);
            // Contoh data
            fputcsv($file, ['12345', 'Budi Santoso', 'X-RPL-1', 'Rekayasa Perangkat Lunak']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
