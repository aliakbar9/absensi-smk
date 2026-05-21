<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            // Cek role (menggunakan strtolower agar tidak error jika di DB huruf besar)
            if (strtolower(auth()->user()->role) !== 'admin') {
                auth()->logout();
                return back()->with('error', 'Akun Anda bukan Admin (Role: ' . auth()->user()->role . ')');
            }

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function dashboard()
    {
        $riwayatPresensiSiswa = \App\Models\Absensi::with(['user', 'mata_pelajaran', 'kelas'])
            ->latest()
            ->take(5)
            ->get();

        $riwayatPresensiGuru = \App\Models\AbsensiGuru::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('riwayatPresensiSiswa', 'riwayatPresensiGuru'));
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function settings()
    {
        $setting = \App\Models\Setting::first();
        return view('admin.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'radius' => 'required|numeric',
            'start_masuk' => 'required',
            'end_masuk' => 'required',
            'start_pulang' => 'required',
            'end_pulang' => 'required',
        ]);

        $setting = \App\Models\Setting::first();
        if (!$setting) {
            $setting = new \App\Models\Setting();
        }

        $setting->fill($request->all());
        $setting->save();

        return back()->with('success', 'Pengaturan sekolah berhasil diperbarui');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
