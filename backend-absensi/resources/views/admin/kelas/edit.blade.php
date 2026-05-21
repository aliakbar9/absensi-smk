@extends('admin.layouts.admin')

@section('title', 'Ubah Data Kelas')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/kelas" class="text-decoration-none text-primary">Data Kelas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah Kelas</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Ubah Data Kelas</h4>
        </div>

        <a href="/admin/kelas" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="/admin/kelas/{{ $kelas->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Nama Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-door-open text-muted"></i></span>
                                <input type="text" name="nama_kelas" class="form-control bg-light border-start-0 @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: XII RPL 1" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                            </div>
                            @error('nama_kelas')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Jurusan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                <select name="jurusan_id" class="form-select bg-light border-start-0 @error('jurusan_id') is-invalid @enderror" required>
                                    <option value="" disabled>-- Pilih Jurusan --</option>
                                    @foreach($jurusan as $j)
                                        <option value="{{ $j->id }}" {{ old('jurusan_id', $kelas->jurusan_id) == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('jurusan_id')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/admin/kelas" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #2E5AAC; border: none; border-radius: 10px;">
                                <i class="fas fa-sync me-2"></i>Perbarui Data Kelas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Kelas</h6>
                    <p class="small text-muted mb-0">
                        Pastikan nama kelas sesuai dengan standar penamaan sekolah (Contoh: X TKJ 1).
                        Mengubah data kelas akan memperbarui seluruh data siswa yang terhubung dengan kelas ini secara otomatis.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
