@extends('admin.layouts.admin')

@section('title', 'Laporan Absensi Siswa')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-calendar-check me-2"></i> Laporan Absensi Siswa</h5>
        <a href="{{ route('absensi.export') }}" class="btn btn-success btn-sm fw-bold shadow-sm">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-hover">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="text-center fw-bold" width="50">No</th>
                        <th class="fw-bold">Guru & Mata Pelajaran</th>
                        <th class="fw-bold text-center">Kelas</th>
                        <th class="fw-bold text-center">Statistik Siswa</th>
                        <th class="fw-bold text-center">Tanggal & Waktu</th>
                        <th class="text-center fw-bold" width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensi as $index => $item)
                    <tr>
                        <td class="text-center text-muted">{{ $absensi->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->user->name ?? 'N/A' }}</div>
                            <div class="text-primary small fw-semibold">
                                <i class="fas fa-book me-1"></i> {{ $item->mata_pelajaran->nama_mata_pelajaran ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 py-2" style="font-weight: 600;">{{ $item->kelas->nama_kelas ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $total = $item->details->count();
                                $hadir = $item->details->where('status', 'hadir')->count();
                            @endphp
                            <div class="progress mb-1" style="height: 6px; width: 100px; margin: 0 auto;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $total > 0 ? ($hadir/$total)*100 : 0 }}%"></div>
                            </div>
                            <small class="fw-bold text-success">{{ $hadir }}</small><small class="text-muted">/{{ $total }} Hadir</small>
                        </td>
                        <td class="text-center">
                            <div class="fw-bold text-secondary" style="font-size: 0.85rem;">{{ $item->created_at->format('d M Y') }}</div>
                            <small class="text-muted" style="font-size: 11px;">{{ $item->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="/admin/absensi/{{ $item->id }}" class="btn btn-info btn-sm text-white px-2" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="/admin/absensi/{{ $item->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-2" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3 d-block opacity-25"></i>
                            Belum ada laporan absensi dari guru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $absensi->links() }}
        </div>
    </div>
</div>

<style>
    .table thead th {
        color: #333;
        border-bottom: 2px solid #dee2e6;
        vertical-align: middle;
        font-size: 14px;
        white-space: nowrap;
    }
    .table-bordered td, .table-bordered th {
        border: 1px solid #dee2e6;
    }
    .btn-sm {
        border-radius: 6px;
        padding: 5px 10px;
    }
    .btn-info {
        background-color: #0dcaf0;
        border: none;
    }
    .btn-danger {
        background-color: #dc3545;
        border: none;
    }
    .gap-1 {
        gap: 0.25rem !important;
    }
</style>
@endsection
