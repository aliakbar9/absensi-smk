<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jurusan')->latest()->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('admin.kelas.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan_id' => 'required'
        ]);

        Kelas::create($request->all());

        return redirect('/admin/kelas')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $jurusan = Jurusan::all();

        return view('admin.kelas.edit', compact('kelas','jurusan'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $kelas->update($request->all());

        return redirect('/admin/kelas')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Kelas::destroy($id);

        return redirect('/admin/kelas')->with('success', 'Data berhasil dihapus');
    }
}
