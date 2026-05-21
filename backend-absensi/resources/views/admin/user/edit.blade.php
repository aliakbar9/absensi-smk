@extends('admin.layouts.admin')

@section('title', 'Ubah Data User')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.index') }}" class="text-decoration-none text-primary">Manajemen User</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah User</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Ubah Data User</h4>
        </div>

        <a href="{{ route('user.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-start-0 @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap user" required>
                                </div>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Email Login</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="Alamat email aktif" required>
                                </div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Role / Hak Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-shield text-muted"></i></span>
                                    <select name="role" class="form-select bg-light border-start-0">
                                        <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru (Aplikasi Mobile)</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator (Web Admin)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Status Akun</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-toggle-on text-muted"></i></span>
                                    <select name="status" class="form-select bg-light border-start-0">
                                        <option value="aktif" {{ ($user->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ ($user->status ?? 'aktif') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <hr class="my-2 opacity-25">
                                <div class="alert alert-warning border-0 small py-2 mt-3" style="background-color: #fff3cd50; color: #856404;">
                                    <i class="fas fa-key me-2"></i> Kosongkan password jika tidak ingin mengganti password login.
                                </div>
                                <label class="form-label fw-bold small text-muted text-uppercase">Ganti Password (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="Masukkan password baru jika perlu...">
                                </div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 mt-4 text-end">
                                <hr class="mb-4 opacity-50">
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm" style="background-color: #2E5AAC; border: none; border-radius: 10px;">
                                    <i class="fas fa-sync me-2"></i> Perbarui Data User
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #2E5AAC !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-user-check me-2"></i>Profil Saat Ini</h6>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle bg-light d-flex align-items-center justify-content-center border" style="width: 80px; height: 80px;">
                            <i class="fas fa-user-circle fa-3x text-muted"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">{{ $user->name }}</h6>
                    <p class="small text-muted mb-3">{{ $user->email }}</p>
                    <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'success' }} px-3 py-2">
                        <i class="fas fa-{{ $user->role == 'admin' ? 'user-shield' : 'chalkboard-teacher' }} me-1"></i>
                        {{ strtoupper($user->role) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
