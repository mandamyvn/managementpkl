@extends('layouts.adminlte')

@section('title', 'Edit Tempat PKL')

@push('styles')
<style>
    .card-custom {
        background-color: #e0f8f5;
        border: 1px solid #b3e0d9;
        position: relative;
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
<div class="container">
    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-edit me-1"></i> Form Edit Tempat PKL</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tempat-pkl.update', $tempat_pkl->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="nama" class="form-label">Nama Tempat</label>
                    <input type="text" name="nama" class="form-control" value="{{ $tempat_pkl->nama }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ $tempat_pkl->alamat }}</textarea>
                </div>

                <div class="form-group mb-4">
                    <label for="pembimbing" class="form-label">Pembimbing</label>
                    <input type="text" name="pembimbing" class="form-control" value="{{ $tempat_pkl->pembimbing }}" required>
                </div>

                <div class="form-group mb-3">
    <label for="nama_pemimpin_dudika">Nama Pemimpin Dudika</label>
    <input type="text" name="nama_pemimpin_dudika" class="form-control" value="{{ $tempat_pkl->nama_pemimpin_dudika }}">
</div>

<div class="form-group mb-3">
    <label for="nama_pembimbing_industri">Nama Pembimbing Industri</label>
    <input type="text" name="nama_pembimbing_industri" class="form-control" value="{{ $tempat_pkl->nama_pembimbing_industri }}">
</div>

<div class="form-group mb-3">
    <label for="telepon">No Telepon</label>
    <input type="text" name="telepon" class="form-control" value="{{ $tempat_pkl->telepon }}">
</div>


                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('tempat-pkl.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
