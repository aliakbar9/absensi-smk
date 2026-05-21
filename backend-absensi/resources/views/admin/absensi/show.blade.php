@extends('admin.layouts.admin')

@section('title', 'Detail Absensi Siswa')

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between">
    <a href="/admin/absensi" class="btn btn-outline-secondary btn-sm shadow-sm px-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
    <div class="text-end">
        <h4 class="fw-bold mb-0 text-dark">Detail Laporan Absensi</h4>
        <small class="text-muted">ID Transaksi: #ABS-{{ $absensi->id }}</small>
    </div>
</div>

@php
    $details = $absensi->details;
    $total = $details->count();
    $hadir = $details->where('status', 'hadir')->count();
    $izin = $details->where('status', 'izin')->count();
    $sakit = $details->where('status', 'sakit')->count();
    $alfa = $details->where('status', 'alfa')->count();
@endphp

<!-- Statistik Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50 d-block">Hadir</small>
                        <h3 class="fw-bold mb-0">{{ $hadir }}</h3>
                    </div>
                    <i class="fas fa-user-check fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50 d-block">Izin</small>
                        <h3 class="fw-bold mb-0">{{ $izin }}</h3>
                    </div>
                    <i class="fas fa-envelope-open-text fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-black-50 d-block">Sakit</small>
                        <h3 class="fw-bold mb-0">{{ $sakit }}</h3>
                    </div>
                    <i class="fas fa-medkit fa-2x text-black-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50 d-block">Alfa</small>
                        <h3 class="fw-bold mb-0">{{ $alfa }}</h3>
                    </div>
                    <i class="fas fa-user-times fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Informasi Utama -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i> Informasi KBM</h6>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded-3">
                    <label class="text-muted small d-block text-uppercase fw-bold mb-1">Guru Pengajar</label>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold;">
                            {{ substr($absensi->user->name ?? 'G', 0, 1) }}
                        </div>
                        <span class="fw-bold text-dark">{{ $absensi->user->name ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Mata Pelajaran</label>
                    <span class="fw-bold text-dark fs-5">{{ $absensi->mata_pelajaran->nama_mata_pelajaran ?? 'N/A' }}</span>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="text-muted small d-block">Kelas</label>
                        <span class="badge bg-secondary px-3 py-2 w-100">{{ $absensi->kelas->nama_kelas ?? 'N/A' }}</span>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small d-block">Total Siswa</label>
                        <span class="badge bg-dark px-3 py-2 w-100">{{ $total }} Orang</span>
                    </div>
                </div>
                <div class="mb-0 pt-3 border-top">
                    <label class="text-muted small d-block">Dilaporkan pada:</label>
                    <span class="fw-bold text-secondary"><i class="far fa-calendar-alt me-1"></i> {{ $absensi->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Hadir Siswa -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-users me-2"></i> Daftar Hadir Siswa</h6>
                <span class="badge bg-light text-dark border">Presentase: {{ number_format(($hadir/$total)*100, 1) }}%</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="60" class="py-3">No</th>
                                <th class="text-start py-3">Nama Siswa</th>
                                <th width="150" class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensi->details as $detail)
                            <tr>
                                <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-dark ps-3">{{ $detail->siswa->nama_siswa ?? 'N/A' }}</td>
                                <td class="text-center p-3">
                                    @if($detail->status == 'hadir')
                                        <div class="badge bg-success-soft text-success border border-success w-100 py-2">
                                            <i class="fas fa-check-circle me-1"></i> HADIR
                                        </div>
                                    @elseif($detail->status == 'sakit')
                                        <div class="badge bg-warning-soft text-warning border border-warning w-100 py-2">
                                            <i class="fas fa-medkit me-1"></i> SAKIT
                                        </div>
                                    @elseif($detail->status == 'izin')
                                        <div class="badge bg-info-soft text-info border border-info w-100 py-2">
                                            <i class="fas fa-envelope-open-text me-1"></i> IZIN
                                        </div>
                                    @else
                                        <div class="badge bg-danger-soft text-danger border border-danger w-100 py-2">
                                            <i class="fas fa-times-circle me-1"></i> ALFA
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i class="fas fa-user-slash fa-3x mb-3 d-block opacity-25"></i>
                                    Data kehadiran siswa tidak ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: #e6fcf5; }
    .bg-warning-soft { background-color: #fff9db; }
    .bg-info-soft { background-color: #e7f5ff; }
    .bg-danger-soft { background-color: #fff5f5; }

    .table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        border-top: none;
    }
    .badge {
        font-weight: 700;
        font-size: 10px;
        letter-spacing: 0.5px;
    }
    .card {
        transition: transform 0.2s;
    }
</style>
@endsection
