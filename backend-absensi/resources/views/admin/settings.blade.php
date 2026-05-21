@extends('admin.layouts.admin')

@section('title', 'Pengaturan Sekolah')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-clock me-2"></i> Pengaturan Jam Operasional & Lokasi</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="/admin/settings/location" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" class="form-control" value="{{ $setting->nama_sekolah ?? 'SMK Darun Najah' }}" required>
                    </div>

                    <div class="row mb-4">
                        <!-- ABSEN MASUK -->
                        <div class="col-md-6">
                            <div class="p-4 border rounded bg-light">
                                <h6 class="fw-bold mb-3 text-success"><i class="fas fa-sign-in-alt me-2"></i> Presensi Masuk</h6>
                                <div class="mb-3">
                                    <label class="small fw-bold">Jam Mulai Masuk</label>
                                    <input type="time" name="start_masuk" class="form-control form-control-lg" value="{{ $setting->start_masuk ?? '06:00' }}" required>
                                    <small class="text-muted">Kapan tombol absen mulai muncul.</small>
                                </div>
                                <div class="mb-0">
                                    <label class="small fw-bold">Jam Selesai Masuk</label>
                                    <input type="time" name="end_masuk" class="form-control form-control-lg" value="{{ $setting->end_masuk ?? '08:00' }}" required>
                                    <small class="text-muted">Batas terakhir boleh absen masuk.</small>
                                </div>
                                {{-- Hidden fields untuk kompatibilitas database --}}
                                <input type="hidden" name="jam_masuk" value="{{ $setting->jam_masuk ?? '07:00' }}">
                            </div>
                        </div>

                        <!-- ABSEN PULANG -->
                        <div class="col-md-6">
                            <div class="p-4 border rounded bg-light">
                                <h6 class="fw-bold mb-3 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Presensi Pulang</h6>
                                <div class="mb-3">
                                    <label class="small fw-bold">Jam Mulai Pulang</label>
                                    <input type="time" name="start_pulang" class="form-control form-control-lg" value="{{ $setting->start_pulang ?? '15:00' }}" required>
                                    <small class="text-muted">Kapan tombol pulang mulai aktif.</small>
                                </div>
                                <div class="mb-0">
                                    <label class="small fw-bold">Jam Selesai Pulang</label>
                                    <input type="time" name="end_pulang" class="form-control form-control-lg" value="{{ $setting->end_pulang ?? '18:00' }}" required>
                                    <small class="text-muted">Batas terakhir boleh absen pulang.</small>
                                </div>
                                {{-- Hidden fields untuk kompatibilitas database --}}
                                <input type="hidden" name="jam_pulang" value="{{ $setting->jam_pulang ?? '15:00' }}">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-map-marked-alt me-2 text-primary"></i> Lokasi & Radius</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Latitude</label>
                            <input type="text" name="latitude" class="form-control" value="{{ $setting->latitude ?? '' }}" required placeholder="Contoh: -8.123456">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Longitude</label>
                            <input type="text" name="longitude" class="form-control" value="{{ $setting->longitude ?? '' }}" required placeholder="Contoh: 113.123456">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Radius (Meter)</label>
                            <input type="number" name="radius" class="form-control" value="{{ $setting->radius ?? 100 }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 shadow-sm py-3 fw-bold mt-3">
                        <i class="fas fa-save me-2"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
