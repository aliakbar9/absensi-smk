@extends('admin.layouts.admin')

@section('title', 'Manajemen Jurusan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-layer-group me-2"></i> Daftar Jurusan</h5>
        <a href="/admin/jurusan/create" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Jurusan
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
                <thead class="bg-light">
                    <tr>
                        <th class="text-center fw-bold" width="70">No</th>
                        <th class="fw-bold">Nama Jurusan / Kompetensi Keahlian</th>
                        <th class="text-center fw-bold" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusan as $j)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td class="ps-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-soft text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $j->nama_jurusan }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/admin/jurusan/{{ $j->id }}/edit" class="btn btn-outline-warning btn-sm px-3" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/admin/jurusan/{{ $j->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25"></i>
                            Belum ada data jurusan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    .btn-sm {
        border-radius: 6px;
        font-size: 12px;
    }
</style>
@endsection
