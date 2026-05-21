@extends('admin.layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-circle me-2 text-primary"></i> Detail Profil Admin</h5>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px; font-size: 40px; font-weight: bold;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <h4 class="mt-3 mb-0 fw-bold">{{ auth()->user()->name }}</h4>
                    <p class="text-muted small">Administrator Sistem</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">NAMA LENGKAP</label>
                        <div class="p-2 bg-light rounded border">{{ auth()->user()->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">ALAMAT EMAIL</label>
                        <div class="p-2 bg-light rounded border">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">ROLE AKSES</label>
                        <div class="p-2 bg-light rounded border text-capitalize">{{ auth()->user()->role }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">BERGABUNG SEJAK</label>
                        <div class="p-2 bg-light rounded border">
                            {{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '-' }}
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.settings') }}" class="btn btn-primary px-4">
                        <i class="fas fa-edit me-2"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
