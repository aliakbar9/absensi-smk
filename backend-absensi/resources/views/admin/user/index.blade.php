@extends('admin.layouts.admin')

@section('title', 'Manajemen User')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">Manajemen User</h4>
            <p class="text-muted small mb-0">Kelola semua akun pengguna sistem (Admin & Guru)</p>
        </div>
        <a href="{{ route('user.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="fas fa-plus me-2"></i> Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="15%">Email</th>
                            <th width="25%">Password</th>
                            <th width="10%">Role</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold ps-3">{{ $user->name }}</td>
                            <td class="ps-3 small">{{ $user->email }}</td>
                            <td class="ps-3">
                                <span class="fw-bold text-primary">{{ $user->password_plain ?? 'N/A' }}</span>
                                <br>
                                <small class="text-muted" style="font-size: 0.6rem;">{{ Str::limit($user->password, 20) }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-primary' }} px-3">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ ($user->status ?? 'aktif') == 'aktif' ? 'bg-success' : 'bg-secondary' }} px-3">
                                    {{ strtoupper($user->status ?? 'aktif') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm fw-bold px-3 text-white">
                                        Edit
                                    </a>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-3" onclick="return confirm('Hapus user ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table thead th { font-weight: 600; color: #333; border-bottom: 2px solid #dee2e6; vertical-align: middle; }
    .table-bordered td, .table-bordered th { border: 1px solid #dee2e6 !important; }
    .badge.bg-primary { background-color: #007bff !important; }
    .badge.bg-danger { background-color: #dc3545 !important; }
    .badge.bg-success { background-color: #28a745 !important; }
    .badge.bg-secondary { background-color: #6c757d !important; }
</style>
@endsection
