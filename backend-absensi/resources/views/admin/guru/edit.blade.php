@extends('admin.layouts.admin')

@section('title', 'Ubah Data Guru')

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/guru" class="text-decoration-none text-primary">Data Guru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah Guru</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Ubah Data Guru</h4>
        </div>

        <a href="/admin/guru" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form action="{{ route('guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-4">
                            <!-- Profile Picture Section -->
                            <div class="col-md-12 text-center mb-2">
                                <div class="position-relative d-inline-block">
                                    @if($guru->foto)
                                        <img src="{{ Storage::url($guru->foto) }}" class="rounded-circle shadow-sm border" width="120" height="120" style="object-fit: cover; border: 4px solid #fff !important;" id="preview-foto">
                                    @else
                                        <div class="mx-auto rounded-circle bg-light text-muted d-flex align-items-center justify-content-center border" style="width: 120px; height: 120px; font-size: 2.5rem; border: 4px solid #fff !important;" id="preview-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                    <label for="foto" class="btn btn-primary rounded-circle position-absolute bottom-0 end-0 shadow" style="width: 35px; height: 35px; padding: 0; display: flex; align-items: center; justify-content: center; border: 2px solid #fff;">
                                        <i class="fas fa-camera" style="font-size: 0.9rem;"></i>
                                    </label>
                                    <input type="file" name="foto" id="foto" class="d-none" accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="mt-2">
                                    <span class="badge bg-light text-dark border px-3">ID Guru: #{{ str_pad($guru->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                @error('foto') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-start-0 @error('name') is-invalid @enderror" value="{{ old('name', $guru->user->name) }}" required>
                                </div>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Email Login</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" value="{{ old('email', $guru->user->email) }}" required>
                                </div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nomor HP / WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fab fa-whatsapp text-muted"></i></span>
                                    <input type="text" name="no_hp" class="form-control bg-light border-start-0 @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $guru->no_hp) }}" required>
                                </div>
                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Hak Akses</label>
                                <select name="role" class="form-select bg-light">
                                    <option value="guru" {{ $guru->user->role == 'guru' ? 'selected' : '' }}>Guru</option>
                                    <option value="admin" {{ $guru->user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Status</label>
                                <select name="status" class="form-select bg-light">
                                    <option value="aktif" {{ ($guru->user->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ ($guru->user->status ?? 'aktif') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <div class="alert alert-warning border-0 small py-2 mb-2" style="background-color: #fff3cd50; color: #856404;">
                                    <i class="fas fa-info-circle me-2"></i> Kosongkan password jika tidak ingin mengganti password login guru.
                                </div>
                                <label class="form-label fw-bold small text-muted text-uppercase">Ganti Password (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="Masukkan password baru...">
                                </div>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 mt-4">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" style="background-color: #2E5AAC; border: none; border-radius: 10px;">
                                    <i class="fas fa-sync me-2"></i> Perbarui Data Guru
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
                    <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Info Terakhir</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="small text-muted d-block">Terakhir diperbarui:</label>
                        <span class="fw-bold text-dark">{{ $guru->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="mb-0">
                        <label class="small text-muted d-block">Terdaftar sejak:</label>
                        <span class="fw-bold text-dark">{{ $guru->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #2E5AAC 0%, #1a3a6d 100%);">
                <div class="card-body p-4 text-white">
                    <h6 class="fw-bold mb-3"><i class="fas fa-user-shield me-2"></i>Keamanan Akun</h6>
                    <p class="small mb-0 opacity-75">
                        Mengubah email atau password akan berdampak pada kredensial login guru di aplikasi mobile. Pastikan guru yang bersangkutan diinformasikan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                let preview = document.getElementById('preview-foto');
                if (preview) {
                    preview.src = e.target.result;
                } else {
                    let placeholder = document.getElementById('preview-placeholder');
                    let img = document.createElement('img');
                    img.id = 'preview-foto';
                    img.className = 'rounded-circle shadow-sm border';
                    img.width = 120;
                    img.height = 120;
                    img.style.objectFit = 'cover';
                    img.style.border = '4px solid #fff !important';
                    img.src = e.target.result;
                    placeholder.parentNode.replaceChild(img, placeholder);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
