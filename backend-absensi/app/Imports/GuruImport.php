<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Guru;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Hash;
use DB;

class GuruImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return DB::transaction(function () use ($row) {
            // 1. Buat User Account
            $user = User::create([
                'name'     => $row['nama'],
                'email'    => $row['email'],
                'password' => Hash::make($row['password'] ?? '12345678'),
                'role'     => 'guru',
                'status'   => 'aktif',
            ]);

            // 2. Buat Data Guru
            return new Guru([
                'user_id' => $user->id,
                'nip'     => $row['nip'],
                'no_hp'   => $row['no_hp'],
            ]);
        });
    }

    public function rules(): array
    {
        return [
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'nip'      => ['nullable', 'unique:gurus,nip'],
            'no_hp'    => ['required'],
            'password' => ['nullable', 'min:8'],
        ];
    }
}
