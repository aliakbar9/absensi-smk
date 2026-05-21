<?php

namespace App\Exports;

use App\Models\AbsensiGuru;
use App\Models\User;
use App\Models\Holiday;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class PresensiGuruExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $year;
    protected $guruId;

    public function __construct($month = null, $year = null, $guruId = null)
    {
        $this->month = $month ?: date('m');
        $this->year = $year ?: date('Y');
        $this->guruId = $guruId;
    }

    public function collection()
    {
        $startDate = Carbon::createFromDate($this->year, $this->month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($this->year, $this->month, 1)->endOfMonth();
        $period = CarbonPeriod::create($startDate, $endDate);

        $users = User::where('role', 'guru')
            ->when($this->guruId, function($query) {
                return $query->where('id', $this->guruId);
            })->get();

        $holidaysData = Holiday::where('tanggal', '<=', $endDate->toDateString())
            ->where(function($q) use ($startDate) {
                $q->where('tanggal_akhir', '>=', $startDate->toDateString())
                  ->orWhere(function($sq) use ($startDate) {
                      $sq->whereNull('tanggal_akhir')
                         ->where('tanggal', '>=', $startDate->toDateString());
                  });
            })->get();

        $holidays = [];
        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            foreach ($holidaysData as $h) {
                $start = $h->tanggal->toDateString();
                $end = $h->tanggal_akhir ? $h->tanggal_akhir->toDateString() : $start;
                if ($dateStr >= $start && $dateStr <= $end) {
                    $holidays[$dateStr] = $h->nama_libur;
                    break;
                }
            }
        }

        $allData = collect();

        foreach ($users as $user) {
            $presensiUser = AbsensiGuru::where('guru_id', $user->id)
                ->whereMonth('tanggal', $this->month)
                ->whereYear('tanggal', $this->year)
                ->get()
                ->keyBy('tanggal');

            foreach ($period as $date) {
                $dateStr = $date->toDateString();
                $isSunday = $date->isSunday();
                $holidayName = $holidays[$dateStr] ?? null;

                if (isset($presensiUser[$dateStr])) {
                    $item = $presensiUser[$dateStr];
                    $status = strtoupper($item->status);
                } else {
                    if ($holidayName) {
                        $status = 'LIBUR: ' . strtoupper($holidayName);
                    } elseif ($isSunday) {
                        $status = 'MINGGU';
                    } else {
                        // Jika hari kerja (termasuk Sabtu) dan sudah lewat tanggalnya, maka ALPA
                        $status = $date->isPast() ? 'ALPA' : '-';
                    }

                    $item = (object)[
                        'user' => $user,
                        'tanggal' => $dateStr,
                        'jam_masuk' => '-',
                        'jam_pulang' => '-',
                        'status' => $status,
                        'keterangan' => $holidayName ?: ($isSunday ? 'Hari Minggu' : '-')
                    ];
                }

                $allData->push([
                    'nama' => $user->name,
                    'tanggal' => $dateStr,
                    'jam_masuk' => $item->jam_masuk ?? '-',
                    'jam_pulang' => $item->jam_pulang ?? '-',
                    'status' => $status,
                    'keterangan' => $item->keterangan ?? '-'
                ]);
            }
        }

        return $allData;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'Tanggal',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
            'Keterangan'
        ];
    }

    public function map($row): array
    {
        static $no = 1;
        return [
            $no++,
            $row['nama'],
            $row['tanggal'],
            $row['jam_masuk'],
            $row['jam_pulang'],
            $row['status'],
            $row['keterangan']
        ];
    }
}
