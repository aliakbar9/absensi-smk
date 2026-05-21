@extends('admin.layouts.admin')

@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-book me-2"></i> Daftar Mata Pelajaran</h5>
        <a href="/admin/mapel/create" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Mapel
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="fw-bold text-center" width="70">No</th>
                        <th class="fw-bold">Mata Pelajaran</th>
                        <th class="fw-bold text-center">Kode Mapel</th>
                        <th class="fw-bold text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mapel as $m)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success-soft text-success rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: #f0fdf4;">
                                    <i class="fas fa-book"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $m->nama_mata_pelajaran }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 py-2" style="font-size: 11px; font-family: monospace;">
                                MP-{{ str_pad($m->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/admin/mapel/{{ $m->id }}/edit" class="btn btn-outline-warning btn-sm px-3" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/admin/mapel/{{ $m->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
                        <td colspan="3" class="text-center py-4 text-muted">Belum ada data mata pelajaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table thead th {
        color: #333;
        border-bottom: 2px solid #dee2e6;
        vertical-align: middle;
    }
    .table-bordered td, .table-bordered th {
        border: 1px solid #dee2e6;
    }
    .btn-sm {
        border-radius: 4px;
        font-size: 13px;
    }
</style>
@endsection
