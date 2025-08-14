@extends('layouts.adminlte')

@section('title', 'Edit Siswa')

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
            <h5 class="card-title mb-0"><i class="fas fa-user-edit me-1"></i> Form Edit Siswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="user_id" class="form-label">Nama User</label>
                    <select name="user_id" class="form-control" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $siswa->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="sekolah" class="form-label">Sekolah</label>
                    <input type="text" name="sekolah" class="form-control" value="{{ $siswa->sekolah }}" required>
                </div>

                <div class="form-group mb-4">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="{{ $siswa->jurusan }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
