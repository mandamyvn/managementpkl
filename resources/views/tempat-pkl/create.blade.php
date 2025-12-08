@extends('layouts.adminlte')

@section('title', 'Tambah Tempat PKL')

@push('styles')
<style>
    .card-custom {
        background-color: #e0f8f5;
        border: 1px solid #b3e0d9;
    }

    .card-custom .card-header {
        background-color: #e0f8f5;
        color: dark;
    }

    .form-control:focus {
        border-color: #2dc1ac;
        box-shadow: 0 0 0 0.1rem rgba(45, 193, 172, 0.25);
    }

    .btn-primary {
        background-color: #b3e0d9;
        border-color: #b3e0d9;
        color: black;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #b3e0d9;
        border-color: #b3e0d9;
        color: black;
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

                <div class="form-group mb-3">
    <label for="nama_pemimpin_dudika">Nama Pemimpin Dudika</label>
    <input type="text" name="nama_pemimpin_dudika" class="form-control" placeholder="Masukkan nama pemimpin dudika">
</div>

<div class="form-group mb-3">
    <label for="nama_pembimbing_industri">Nama Pembimbing Industri</label>
    <input type="text" name="nama_pembimbing_industri" class="form-control" placeholder="Masukkan nama pembimbing industri">
</div>

<div class="form-group mb-3">
    <label for="telepon">No Telepon</label>
    <input type="text" name="telepon" class="form-control" placeholder="Masukkan no telepon">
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
