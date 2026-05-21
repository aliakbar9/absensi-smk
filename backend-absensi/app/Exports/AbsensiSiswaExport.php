<?php

namespace App\Exports;

use App\Models\AbsensiDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class AbsensiSiswaExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month ?: date('m');
        $this->year = $year ?: date('Y');
    }

    public function collection()
    {
        return AbsensiDetail::with(['absensi.user', 'absensi.kelas', 'absensi.mata_pelajaran', 'siswa'])
            ->whereHas('absensi', function($query) {
                $query->whereMonth('tanggal', $this->month)
                      ->whereYear('tanggal', $this->year);
            })
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Guru Pengampu',
            'Mata Pelajaran',
            'Kelas',
            'Tanggal',
            'Waktu',
            'Nama Siswa',
            'Status Kehadiran'
        ];
    }

    public function map($detail): array
    {
        static $no = 1;
        return [
            $no++,
            $detail->absensi->user->name ?? 'N/A',
            $detail->absensi->mata_pelajaran->nama_mata_pelajaran ?? 'N/A',
            $detail->absensi->kelas->nama_kelas ?? 'N/A',
            $detail->absensi->tanggal,
            $detail->absensi->created_at->format('H:i'),
            $detail->siswa->nama_siswa ?? 'N/A',
            strtoupper($detail->status)
        ];
    }
}
