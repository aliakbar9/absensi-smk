@extends('admin.layouts.admin')

@section('title', 'Tambah Data User')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/user" class="text-decoration-none text-primary">Manajemen User</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah User</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Tambah User Baru</h4>
        </div>

        <a href="/admin/user" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="{{ route('user.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="name" class="form-control bg-light border-start-0 @error('name') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                                    </div>
                                    @error('name')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" placeholder="email@sekolah.id" value="{{ old('email') }}" required autocomplete="off">
                                    </div>
                                    @error('email')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                                    </div>
                                    @error('password')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">No. WhatsApp</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fab fa-whatsapp text-muted"></i></span>
                                        <input type="text" name="no_hp" class="form-control bg-light border-start-0 @error('no_hp') is-invalid @enderror" placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}">
                                    </div>
                                    @error('no_hp')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">Role / Hak Akses</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-shield-alt text-muted"></i></span>
                                        <select name="role" class="form-select bg-light border-start-0">
                                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru (Akses Mobile)</option>
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator (Akses Web)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted text-uppercase small">Status Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-toggle-on text-muted"></i></span>
                                        <select name="status" class="form-select bg-light border-start-0">
                                            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #4C9F38; border: none; border-radius: 10px;">
                                <i class="fas fa-save me-2"></i>Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #2E5AAC !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-user-shield me-2"></i>Keamanan Akun</h6>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-lock text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <p class="small text-muted mb-0">
                        Pastikan password terdiri dari minimal 8 karakter dengan kombinasi huruf dan angka untuk keamanan tingkat lanjut.
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px; border-left: 5px solid #4C9F38;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark"><i class="fas fa-info-circle me-2"></i>Alur Sistem</h6>
                    <p class="small text-muted mb-0">
                        Setelah user dibuat dengan role <b>Guru</b>, Anda harus melengkapi data detail guru di menu <b>Data Guru</b> agar akun tersebut dapat melakukan presensi di aplikasi mobile.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
