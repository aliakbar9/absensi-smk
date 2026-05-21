@extends('admin.layouts.admin')

@section('title', 'Tambah Data Guru')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/guru" class="text-decoration-none text-primary">Data Guru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Guru</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Tambah Data Guru</h4>
        </div>

        <a href="/admin/guru" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="{{ route('guru.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted text-uppercase small">Pilih Akun Guru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-circle text-muted"></i></span>
                                <select name="user_id" class="form-select bg-light border-start-0 @error('user_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>-- Pilih User Guru --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-text small text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Hanya menampilkan user dengan role 'guru' yang belum memiliki data profil guru.
                            </div>
                            @error('user_id')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted text-uppercase small">No. WhatsApp / HP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fab fa-whatsapp text-muted"></i></span>
                                <input type="text" name="no_hp" class="form-control bg-light border-start-0 @error('no_hp') is-invalid @enderror" placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}" required>
                            </div>
                            @error('no_hp')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted text-uppercase small">Foto Profil (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-image text-muted"></i></span>
                                <input type="file" name="foto" class="form-control bg-light border-start-0 @error('foto') is-invalid @enderror">
                            </div>
                            <div class="form-text small text-muted mt-1">Format: JPG, PNG, JPEG. Maks: 2MB.</div>
                            @error('foto')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #4C9F38; border: none; border-radius: 10px;">
                                <i class="fas fa-save me-2"></i>Simpan Data Guru
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #2E5AAC !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-lightbulb me-2"></i>Informasi Penting</h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-0">
                        Data Guru terintegrasi dengan akun User. Pastikan Anda telah membuat akun user dengan role <b>Guru</b> di menu <a href="/admin/user" class="text-decoration-none fw-bold">Manajemen User</a> sebelum menambahkan detail data guru di sini.
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #4C9F38 0%, #2E5AAC 100%);">
                <div class="card-body p-4 text-white">
                    <h6 class="fw-bold mb-3"><i class="fas fa-shield-alt me-2"></i>Keamanan Data</h6>
                    <p class="small mb-0 opacity-75">
                        Nomor HP akan digunakan untuk notifikasi sistem dan koordinasi. Pastikan nomor dalam format yang benar agar dapat dihubungi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
