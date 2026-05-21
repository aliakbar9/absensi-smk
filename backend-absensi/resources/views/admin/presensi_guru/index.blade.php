@extends('admin.layouts.admin')

@section('title', 'Presensi Kehadiran Guru')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-check me-2"></i> Laporan Kehadiran Guru</h5>
        <a href="/admin/presensi-guru-export" class="btn btn-success btn-sm fw-bold shadow-sm">
            <i class="fas fa-file-excel me-2"></i> Export Excel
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
                        <th class="fw-bold">Guru</th>
                        <th class="text-center fw-bold">Masuk (Waktu & Bukti)</th>
                        <th class="text-center fw-bold">Pulang (Waktu & Bukti)</th>
                        <th class="text-center fw-bold">Status</th>
                        <th class="text-center fw-bold" width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presensi as $index => $item)
                    <tr>
                        <td class="text-center text-muted">{{ $presensi->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->user->name ?? 'N/A' }}</div>
                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</small>
                        </td>

                        @if($item->status == 'hadir')
                            <!-- TAMPILAN JIKA HADIR -->
                            <td class="text-center">
                                @if($item->jam_masuk)
                                    <div class="badge bg-success-soft text-success p-2 w-100 mb-1">
                                        <i class="far fa-clock me-1"></i> {{ $item->jam_masuk }}
                                    </div>
                                    <div class="d-flex justify-content-center gap-1">
                                        @if($item->foto_masuk)
                                            <a href="{{ Storage::url('presensi/'.$item->foto_masuk) }}" target="_blank" class="btn btn-outline-info btn-xs" title="Lihat Foto Masuk">
                                                <i class="fas fa-camera"></i>
                                            </a>
                                        @endif
                                        @if($item->latitude_masuk && $item->longitude_masuk)
                                            <a href="https://www.google.com/maps?q={{ $item->latitude_masuk }},{{ $item->longitude_masuk }}" target="_blank" class="btn btn-outline-danger btn-xs" title="Lokasi Masuk">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->jam_pulang)
                                    <div class="badge bg-primary-soft text-primary p-2 w-100 mb-1">
                                        <i class="far fa-clock me-1"></i> {{ $item->jam_pulang }}
                                    </div>
                                    <div class="d-flex justify-content-center gap-1">
                                        @if($item->foto_pulang)
                                            <a href="{{ Storage::url('presensi/'.$item->foto_pulang) }}" target="_blank" class="btn btn-outline-info btn-xs" title="Lihat Foto Pulang">
                                                <i class="fas fa-camera"></i>
                                            </a>
                                        @endif
                                        @if($item->latitude_pulang && $item->longitude_pulang)
                                            <a href="https://www.google.com/maps?q={{ $item->latitude_pulang }},{{ $item->longitude_pulang }}" target="_blank" class="btn btn-outline-danger btn-xs" title="Lokasi Pulang">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border p-2 w-100">Belum Pulang</span>
                                @endif
                            </td>
                        @else
                            <!-- TAMPILAN JIKA IZIN / SAKIT (PROFESIONAL LOOK) -->
                            <td colspan="2" class="bg-light px-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-start">
                                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 9px;">Alasan / Keterangan:</small>
                                        <div class="text-dark italic small">"{{ $item->keterangan ?? 'Tidak ada keterangan' }}"</div>
                                    </div>
                                    @if($item->foto_masuk)
                                        <a href="{{ Storage::url('presensi/'.$item->foto_masuk) }}" target="_blank" class="btn btn-info btn-sm shadow-sm px-3">
                                            <i class="fas fa-file-medical me-1"></i> Lihat Bukti
                                        </a>
                                    @endif
                                </div>
                            </td>
                        @endif

                        <td class="text-center">
                            @php
                                $statusClass = [
                                    'hadir' => 'bg-success text-white',
                                    'izin' => 'bg-warning text-dark',
                                    'sakit' => 'bg-danger text-white'
                                ][$item->status] ?? 'bg-secondary text-white';
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-2 w-100 text-uppercase" style="font-size: 10px;">{{ $item->status }}</span>
                        </td>
                        <td class="text-center">
                            <form action="/admin/presensi-guru/{{ $item->id }}" method="POST" onsubmit="return confirm('Hapus data presensi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 d-block opacity-25"></i>
                            Belum ada data presensi hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $presensi->links() }}
        </div>
    </div>
</div>

<style>
    .btn-xs { padding: 0.25rem 0.4rem; font-size: 0.75rem; }
    .bg-success-soft { background-color: #e6fcf5; border: 1px solid #c3fae8; }
    .bg-primary-soft { background-color: #e7f5ff; border: 1px solid #d0ebff; }
    .table thead th { font-size: 12px; letter-spacing: 0.5px; color: #555; }
    .badge { border-radius: 4px; }
</style>
@endsection
