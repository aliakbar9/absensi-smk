@extends('admin.layouts.admin')

@section('title', 'Tambah Data Jurusan')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/jurusan" class="text-decoration-none text-primary">Data Jurusan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Jurusan</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Tambah Data Jurusan</h4>
        </div>

        <a href="/admin/jurusan" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="/admin/jurusan" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Nama Jurusan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                <input type="text" name="nama_jurusan" class="form-control bg-light border-start-0 @error('nama_jurusan') is-invalid @enderror" placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('nama_jurusan') }}" required>
                            </div>
                            @error('nama_jurusan')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #4C9F38; border: none; border-radius: 10px;">
                                <i class="fas fa-save me-2"></i>Simpan Data Jurusan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #4C9F38 !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Panduan Pengisian</h6>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                            <span class="small text-muted"><b>Nama Jurusan:</b> Masukkan nama kompetensi keahlian secara lengkap tanpa disingkat untuk keperluan administrasi resmi.</span>
                        </li>
                        <li class="d-flex">
                            <i class="fas fa-exclamation-triangle text-warning me-3 mt-1"></i>
                            <span class="small text-muted">Data jurusan akan digunakan sebagai pengelompokan kelas dan siswa. Pastikan ejaan sudah benar.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
