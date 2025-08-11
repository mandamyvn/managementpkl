@extends('layouts.adminlte')

@section('title', 'Tambah Siswa')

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
<div class="container">
    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-user-plus me-1"></i> Form Tambah Siswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="user_id" class="form-label">Nama User</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="sekolah" class="form-label">Sekolah</label>
                    <input type="text" name="sekolah" class="form-control" required placeholder="Masukkan nama sekolah">
                </div>

                <div class="form-group mb-4">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" required placeholder="Masukkan jurusan">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
