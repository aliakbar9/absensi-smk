@extends('admin.layouts.admin')

@section('title', 'Manajemen Hari Libur')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-calendar-alt me-2"></i> Daftar Hari Libur</h5>
        <a href="{{ route('holiday.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Hari Libur
        </a>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-0 m-0">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" width="80">No</th>
                        <th>Nama Libur</th>
                        <th>Rentang Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $h)
                    <tr>
                        <td class="ps-4">{{ ($holidays->currentPage()-1) * $holidays->perPage() + $loop->iteration }}</td>
                        <td><span class="fw-bold text-dark">{{ $h->nama_libur }}</span></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="badge bg-soft-info text-info px-3 py-2 mb-1">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($h->tanggal)->translatedFormat('d F Y') }}
                                </span>
                                @if($h->tanggal_akhir)
                                <span class="badge bg-soft-secondary text-secondary px-3 py-2">
                                    <i class="fas fa-arrow-down me-1"></i> s/d
                                </span>
                                <span class="badge bg-soft-info text-info px-3 py-2 mt-1">
                                    <i class="far fa-calendar-check me-1"></i>
                                    {{ \Carbon\Carbon::parse($h->tanggal_akhir)->translatedFormat('d F Y') }}
                                </span>
                                @endif
                            </div>
                        </td>
                        <td><span class="text-muted small">{{ $h->keterangan ?? '-' }}</span></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('holiday.edit', $h->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('holiday.destroy', $h->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus hari libur ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" alt="Empty" style="width: 80px; opacity: 0.3;">
                            <p class="mt-3 text-muted">Belum ada data hari libur terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($holidays->hasPages())
    <div class="card-footer bg-white">
        {{ $holidays->links() }}
    </div>
    @endif
</div>

<style>
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
    .bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); }
</style>
@endsection
