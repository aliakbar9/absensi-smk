@extends('admin.layouts.admin')

@section('title', 'Data Guru')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">Data Guru</h4>
            <p class="text-muted small mb-0">Daftar tenaga pengajar SMK Darun Najah</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel me-2"></i> Import Guru
            </button>
            <a href="{{ route('guru.create') }}" class="btn btn-primary shadow-sm px-4">
                <i class="fas fa-plus me-2"></i> Tambah Guru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center fw-bold" width="5%">No</th>
                            <th class="fw-bold">Guru & Informasi Kontak</th>
                            <th class="text-center fw-bold">Hak Akses</th>
                            <th class="text-center fw-bold">Status Akun</th>
                            <th class="text-center fw-bold" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guru as $index => $item)
                        <tr>
                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="rounded-circle border me-3" width="45" height="45" style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; font-weight: 600;">
                                            {{ substr($item->user->name ?? 'G', 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark mb-0">{{ $item->user->name ?? 'User Terhapus' }}</div>
                                        <div class="text-muted small"><i class="fas fa-envelope me-1"></i> {{ $item->user->email ?? '-' }}</div>
                                        <div class="text-success small fw-bold"><i class="fab fa-whatsapp me-1"></i> {{ $item->no_hp ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ ($item->user->role ?? '') == 'admin' ? 'bg-dark' : 'bg-primary-soft text-primary border-primary' }} border px-3 py-2" style="font-size: 10px;">
                                    {{ strtoupper($item->user->role ?? 'guru') }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php $status = $item->user->status ?? 'aktif'; @endphp
                                <div class="badge {{ $status == 'aktif' ? 'bg-success-soft text-success border-success' : 'bg-danger-soft text-danger border-danger' }} border px-3 py-2" style="font-size: 10px;">
                                    <i class="fas {{ $status == 'aktif' ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ strtoupper($status) }}
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('guru.edit', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('guru.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm" onclick="return confirm('Hapus data guru ini?')">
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
                                Belum ada data guru yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('guru.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Data Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i> Sistem akan otomatis membuatkan akun user (role: guru) berdasarkan data di file.
                            <br>
                            <a href="{{ route('guru.download-template') }}" class="fw-bold text-decoration-none">
                                <i class="fas fa-download me-1"></i> Unduh Template CSV
                            </a>
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel/CSV</label>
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
    .bg-success-soft { background-color: #dcfce7; }
    .bg-danger-soft { background-color: #fee2e2; }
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

    .btn-outline-primary:hover {
        background-color: var(--primary);
        border-color: var(--primary);
    }
</style>
@endsection
