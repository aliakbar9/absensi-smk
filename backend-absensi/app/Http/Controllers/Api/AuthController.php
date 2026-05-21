<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Login gagal'
            ], 401);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Email tidak terdaftar'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Email terverifikasi. Silakan masukkan password baru.'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json(['success' => true, 'message' => 'Password berhasil diperbarui']);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Password lama salah'], 400);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['success' => true, 'message' => 'Password berhasil diperbarui']);
    }

    public function updateStatus(Request $request)
    {
        $request->validate(['status' => 'required|in:aktif,nonaktif', 'user_id' => 'required']);

        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $user = User::find($request->user_id);
        if (!$user) return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        $user->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => 'Status berhasil diubah menjadi ' . $request->status]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
        ]);

        // Gunakan strtolower untuk menghindari masalah huruf besar/kecil
        $role = strtolower($user->role);
        if ($role == 'guru' || $role == 'admin') {
            $user->guru()->updateOrCreate(
                ['user_id' => $user->id],
                ['no_hp' => $request->no_hp]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'user' => $user->load('guru')
        ]);
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('foto')) {
            try {
                $file = $request->file('foto');
                // Beri nama unik dengan timestamp agar tidak terkena cache browser/HP
                $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Pastikan folder storage/app/public/profile ada
                if (!\Illuminate\Support\Facades\Storage::disk('public')->exists('profile')) {
                    \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('profile');
                }

                // Simpan file
                $file->storeAs('profile', $filename, 'public');

                // Hapus foto lama jika ada
                if ($user->foto) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete('profile/' . $user->foto);
                }

                // Update database
                $user->update(['foto' => $filename]);

                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil diperbarui',
                    'foto' => $filename
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal simpan file: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'File tidak ditemukan'], 400);
    }
}
