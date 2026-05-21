@extends('admin.layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                        <p class="mb-0 opacity-75">Sistem Absensi SMK Darun Najah siap membantu Anda memantau aktivitas hari ini.</p>
                    </div>
                    <div class="col-md-4 text-end d-none d-md-block">
                        <img src="https://img.icons8.com/clouds/200/education.png" alt="Icon" class="position-absolute" style="top: -40px; right: 20px; width: 180px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Card Statistik -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3 card-stat">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-info-soft text-info me-3">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h6 class="text-muted mb-0 fw-bold">Total Guru</h6>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="mb-0 fw-bold">{{ \App\Models\User::where('role', 'guru')->count() }}</h2>
                    <small class="ms-2 text-muted small">Aktif</small>
                </div>
            </div>
            <a href="/admin/guru" class="card-footer bg-transparent border-0 text-info small fw-bold d-flex justify-content-between align-items-center py-3">
                Manage Data <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3 card-stat">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-warning-soft text-warning me-3">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h6 class="text-muted mb-0 fw-bold">Total Siswa</h6>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="mb-0 fw-bold">{{ \App\Models\Siswa::count() }}</h2>
                    <small class="ms-2 text-muted small">Terdaftar</small>
                </div>
            </div>
            <a href="/admin/siswa" class="card-footer bg-transparent border-0 text-warning small fw-bold d-flex justify-content-between align-items-center py-3">
                Manage Data <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3 card-stat">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-success-soft text-success me-3">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <h6 class="text-muted mb-0 fw-bold">Total Kelas</h6>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="mb-0 fw-bold">{{ \App\Models\Kelas::count() }}</h2>
                    <small class="ms-2 text-muted small">Ruangan</small>
                </div>
            </div>
            <a href="/admin/kelas" class="card-footer bg-transparent border-0 text-success small fw-bold d-flex justify-content-between align-items-center py-3">
                Manage Data <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 rounded-3 card-stat text-white" style="background: linear-gradient(135deg, #2E5AAC, #1e3a8a);">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-white-50 text-white me-3">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h6 class="text-white-50 mb-0 fw-bold">Hari Ini</h6>
                </div>
                <h4 class="mb-0 fw-bold">{{ date('d M Y') }}</h4>
                <div id="live-clock" class="small text-white-50">00:00:00 WIB</div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-4">
    <!-- Presensi Guru Hari Ini -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2 text-primary"></i> Presensi Guru (Hari Ini)</h6>
                <a href="/admin/presensi-guru" class="btn btn-light btn-sm fw-bold">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-3 border-0">Guru</th>
                                <th class="text-center border-0">Status</th>
                                <th class="text-center border-0">Masuk</th>
                                <th class="text-end pe-3 border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatPresensiGuru as $row)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 11px;">
                                            {{ substr($row->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div class="fw-bold small text-dark">{{ $row->user->name ?? '-' }}</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $color = $row->status == 'hadir' ? 'success' : ($row->status == 'izin' ? 'warning' : 'danger');
                                    @endphp
                                    <span class="badge bg-{{ $color }}-soft text-{{ $color }} border border-{{ $color }} px-2 py-1" style="font-size: 9px;">
                                        {{ strtoupper($row->status) }}
                                    </span>
                                </td>
                                <td class="text-center small fw-bold text-muted">{{ $row->jam_masuk ?? '--:--' }}</td>
                                <td class="text-end pe-3">
                                    <a href="/admin/presensi-guru" class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2" style="font-size: 10px;">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted small italic">Belum ada aktivitas pagi ini</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Absensi Siswa Terbaru -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-clipboard-check me-2 text-success"></i> KBM Terakhir</h6>
            </div>
            <div class="card-body">
                <div class="timeline-small">
                    @forelse($riwayatPresensiSiswa as $row)
                    <div class="timeline-item d-flex mb-3">
                        <div class="timeline-marker bg-success text-white me-3">
                            <i class="fas fa-book-reader" style="font-size: 10px;"></i>
                        </div>
                        <div class="timeline-content border-bottom pb-2 w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold small text-dark">{{ $row->mata_pelajaran->nama_mata_pelajaran ?? '-' }}</span>
                                <small class="text-muted" style="font-size: 10px;">{{ $row->created_at->format('H:i') }} WIB</small>
                            </div>
                            <div class="text-muted" style="font-size: 11px;">
                                Guru: {{ $row->user->name ?? '-' }} • Kelas: <span class="text-primary fw-bold">{{ $row->kelas->nama_kelas ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-3 text-muted small italic">Belum ada KBM hari ini</div>
                    @endforelse
                </div>
                <div class="text-center mt-3">
                    <a href="/admin/absensi" class="text-decoration-none small fw-bold">Lihat Laporan Absensi <i class="fas fa-chevron-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-info-soft { background-color: #e0f2fe; }
    .bg-warning-soft { background-color: #fef3c7; }
    .bg-success-soft { background-color: #dcfce7; }
    .bg-danger-soft { background-color: #fee2e2; }
    .bg-primary-soft { background-color: #e0e7ff; }
    .bg-white-50 { background-color: rgba(255,255,255,0.2); }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .card-stat {
        transition: all 0.3s;
        border: 1px solid rgba(0,0,0,0.02) !important;
    }
    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }

    .timeline-marker {
        width: 24px;
        height: 24px;
        min-width: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }

    .timeline-item:last-child .timeline-content {
        border-bottom: none !important;
    }
</style>

<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
        document.getElementById('live-clock').textContent = timeStr;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endsection
