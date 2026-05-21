@extends('admin.layouts.admin')

@section('title', 'Ubah Data Jurusan')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/jurusan" class="text-decoration-none text-primary">Data Jurusan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah Jurusan</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Ubah Data Jurusan</h4>
        </div>

        <a href="/admin/jurusan" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="/admin/jurusan/{{ $jurusan->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted">Nama Jurusan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                <input type="text" name="nama_jurusan" class="form-control bg-light border-start-0 @error('nama_jurusan') is-invalid @enderror" placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required>
                            </div>
                            @error('nama_jurusan')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/admin/jurusan" class="btn btn-light px-4 fw-semibold" style="border-radius: 10px;">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="background-color: #2E5AAC; border: none; border-radius: 10px;">
                                <i class="fas fa-sync me-2"></i>Perbarui Data Jurusan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="bg-primary p-3 text-white" style="background-color: #2E5AAC !important;">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Keterangan</h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-0">
                        Nama jurusan digunakan untuk mengelompokkan data kelas dan siswa.
                        Disarankan menggunakan nama lengkap jurusan tanpa singkatan untuk keperluan laporan resmi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
