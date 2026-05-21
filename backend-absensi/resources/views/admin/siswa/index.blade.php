@extends('admin.layouts.admin')

@section('title', 'Data Siswa')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-graduate me-2"></i> Daftar Siswa</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel me-1"></i> Import Excel
            </button>
            <a href="/admin/siswa/create" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Siswa
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="fw-bold text-center" width="50">No</th>
                        <th class="fw-bold">Informasi Siswa</th>
                        <th class="fw-bold text-center">NIS</th>
                        <th class="fw-bold text-center">Kelas & Jurusan</th>
                        <th class="fw-bold text-center" width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-info-soft text-info d-flex align-items-center justify-content-center me-3 border border-info" style="width: 42px; height: 42px; font-weight: 600;">
                                    {{ substr($s->nama, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $s->nama }}</div>
                                    <small class="text-muted">NIS: {{ $s->nis }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="badge bg-primary-soft text-primary border border-primary px-3 py-2" style="font-size: 11px;">
                                <i class="fas fa-door-open me-1"></i> {{ $s->kelas->nama_kelas }}
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="small text-dark fw-bold">
                                <i class="fas fa-graduation-cap me-1 text-secondary"></i> {{ $s->kelas->jurusan->nama_jurusan }}
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/admin/siswa/{{ $s->id }}/edit" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <form action="/admin/siswa/{{ $s->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm">
                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fa-3x mb-3 d-block opacity-25"></i>
                            Belum ada data siswa yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i> Pastikan format Excel sesuai. Kolom yang dibutuhkan:
                            <strong>nis, nama, kelas, jurusan</strong>.
                            <br>
                            <a href="{{ route('siswa.download-template') }}" class="fw-bold text-decoration-none">
                                <i class="fas fa-download me-1"></i> Unduh Template CSV
                            </a>
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel (.xlsx, .xls)</label>
                        <input type="file" name="file" class="form-control" id="file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-info-soft { background-color: #e0f2fe; }
    .bg-primary-soft { background-color: #e0e7ff; }

    .table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .table tbody tr:hover {
        background-color: #f1f5f9;
        transition: 0.2s;
    }
</style>
@endsection
