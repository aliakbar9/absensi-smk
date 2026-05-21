<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jurusan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $kelas = Kelas::where('nama_kelas', $row['kelas'])->first();
        $jurusan = Jurusan::where('nama_jurusan', $row['jurusan'])->first();

        return new Siswa([
            'nis'        => $row['nis'],
            'nama'       => $row['nama'],
            'kelas_id'   => $kelas->id,
            'jurusan_id' => $jurusan->id,
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'unique:siswa,nis'],
            'nama' => ['required'],
            'kelas' => ['required', 'exists:kelas,nama_kelas'],
            'jurusan' => ['required', 'exists:jurusans,nama_jurusan'],
        ];
    }
}
