<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use App\Imports\GuruImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with('user')->latest()->get();
        return view('admin.guru.index', compact('guru'));
    }

    public function create()
    {
        // Ambil user yang rolenya guru tapi belum ada di tabel guru
        $users = User::where('role', 'guru')->doesntHave('guru')->get();
        return view('admin.guru.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'no_hp' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['user_id', 'no_hp']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        Guru::create($data);

        return redirect('/admin/guru')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit($id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'no_hp' => 'required',
            'role' => 'required|in:guru,admin',
            'status' => 'required|in:aktif,nonaktif',
            'password' => 'nullable|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 1. Update Data di Tabel Users
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $userData['password'] = bcrypt($request->password);
        }

        $guru->user->update($userData);

        // 2. Update Data di Tabel Gurus
        $guruData = [
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $guruData['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($guruData);

        return redirect('/admin/guru')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        // Hapus foto dari storage
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        $guru->delete();
        return redirect('/admin/guru')->with('success', 'Data guru berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new GuruImport, $request->file('file'));
            return redirect('/admin/guru')->with('success', 'Data guru berhasil diimport');
        } catch (\Exception $e) {
            return redirect('/admin/guru')->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_guru.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['nama', 'email', 'nip', 'no_hp', 'password']);
            // Contoh data
            fputcsv($file, ['Guru Baru', 'guru.baru@sekolah.sch.id', '198701012010011001', '08123456789', 'password123']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
