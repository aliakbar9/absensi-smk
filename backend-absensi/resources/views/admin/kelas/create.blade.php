@extends('admin.layouts.admin')

@section('title', 'Tambah Data Kelas')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/kelas" class="text-decoration-none text-primary">Data Kelas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Kelas</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Tambah Data Kelas</h4>
        </div>

        <a href="/admin/kelas" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="/admin/kelas" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Nama Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-door-open text-muted"></i></span>
                                <input type="text" name="nama_kelas" class="form-control bg-light border-start-0 @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: XII RPL 1" value="{{ old('nama_kelas') }}" required>
                            </div>
                            @error('nama_kelas')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Pilih Jurusan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                <select name="jurusan_id" class="form-select bg-light border-start-0 @error('jurusan_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>-- Pilih Jurusan --</option>
                                    @foreach($jurusan as $j)
                                        <option value="{{ $j->id }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('jurusan_id')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #4C9F38; border: none; border-radius: 10px;">
                                <i class="fas fa-save me-2"></i>Simpan Data Kelas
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
                            <span class="small text-muted"><b>Nama Kelas:</b> Masukkan nama kelas secara lengkap. Gunakan angka romawi untuk tingkat (X, XI, XII).</span>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                            <span class="small text-muted"><b>Jurusan:</b> Pilih jurusan yang menaungi kelas tersebut. Jika jurusan belum ada, tambahkan dulu di menu <a href="/admin/jurusan" class="text-decoration-none">Data Jurusan</a>.</span>
                        </li>
                        <li class="d-flex">
                            <i class="fas fa-exclamation-triangle text-warning me-3 mt-1"></i>
                            <span class="small text-muted">Pastikan data yang Anda masukkan sudah benar sebelum menekan tombol simpan.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-4 p-3 bg-white shadow-sm d-flex align-items-center" style="border-radius: 12px; border-left: 5px solid #2E5AAC;">
                <div class="me-3">
                    <i class="fas fa-lightbulb text-primary fs-3"></i>
                </div>
                <div>
                    <p class="small mb-0 text-muted">Data kelas yang telah disimpan akan langsung muncul di aplikasi mobile guru saat melakukan absensi siswa.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
