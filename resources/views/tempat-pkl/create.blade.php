@extends('layouts.adminlte')

@section('title', 'Tambah Tempat PKL')

@push('styles')
<style>
    .card-custom {
        background-color: #e0f8f5;
        border: 1px solid #b3e0d9;
    }

    .card-custom .card-header {
        background-color: #2dc1ac;
        color: white;
    }

    .form-control:focus {
        border-color: #2dc1ac;
        box-shadow: 0 0 0 0.1rem rgba(45, 193, 172, 0.25);
    }

    .btn-primary {
        background-color: #2dc1ac;
        border-color: #2dc1ac;
    }

    .btn-primary:hover {
        background-color: #26a493;
        border-color: #26a493;
    }

    label {
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-building me-2"></i> Form Tambah Tempat PKL
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tempat-pkl.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="nama" class="form-label">Nama Tempat</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama tempat">
                </div>

                <div class="form-group mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <div class="form-group mb-4">
                    <label for="pembimbing" class="form-label">Pembimbing</label>
                    <input type="text" name="pembimbing" class="form-control" required placeholder="Masukkan nama pembimbing">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('tempat-pkl.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
