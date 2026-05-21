@extends('admin.layouts.admin')

@section('title', 'Ubah Data Siswa')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/siswa" class="text-decoration-none text-primary">Data Siswa</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah Siswa</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Ubah Data Siswa</h4>
        </div>

        <a href="/admin/siswa" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="/admin/siswa/{{ $siswa->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted">NIS (Nomor Induk Siswa)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                        <input type="text" name="nis" class="form-control bg-light border-start-0 @error('nis') is-invalid @enderror" placeholder="Masukkan NIS" value="{{ old('nis', $siswa->nis) }}">
                                    </div>
                                    @error('nis')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted">Nama Lengkap Siswa</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="nama" class="form-control bg-light border-start-0 @error('nama') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('nama', $siswa->nama) }}" required>
                                    </div>
                                    @error('nama')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted">Jurusan</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                        <select name="jurusan_id" class="form-select bg-light border-start-0 @error('jurusan_id') is-invalid @enderror" required>
                                            <option value="" disabled>-- Pilih Jurusan --</option>
                                            @foreach($jurusan as $j)
                                                <option value="{{ $j->id }}" {{ old('jurusan_id', $siswa->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('jurusan_id')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted">Kelas</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-door-open text-muted"></i></span>
                                        <select name="kelas_id" class="form-select bg-light border-start-0 @error('kelas_id') is-invalid @enderror" required>
                                            <option value="" disabled>-- Pilih Kelas --</option>
                                            @foreach($kelas as $k)
                                                <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('kelas_id')
                                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/admin/siswa" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #2E5AAC; border: none; border-radius: 10px;">
                                <i class="fas fa-sync me-2"></i>Perbarui Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #2E5AAC !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Status Update</h6>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user-graduate fa-2x text-primary" style="color: #2E5AAC !important;"></i>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Sedang mengubah data:</p>
                    <h6 class="fw-bold text-dark">{{ $siswa->nama }}</h6>
                    <span class="badge bg-light text-primary border border-primary px-3 py-2 mt-2" style="color: #2E5AAC !important; border-color: #2E5AAC !important;">{{ $siswa->nis }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
