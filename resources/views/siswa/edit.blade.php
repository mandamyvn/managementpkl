@extends('layouts.adminlte')

@section('title', 'Edit Siswa')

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
<div class="container pt-3">
    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-user-edit me-1"></i> Form Edit Siswa
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')

             {{-- Nama Lengkap --}}
<div class="form-group mb-3">
    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" id="nama_lengkap" 
           class="form-control" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" 
           required>
</div>


                {{-- NIS --}}
                <div class="form-group mb-3">
                    <label for="nis">NIS</label>
                    <input type="text" name="nis" id="nis" class="form-control" 
                           value="{{ old('nis', $siswa->nis) }}" required>
                </div>

                {{-- Sekolah --}}
                <div class="form-group mb-3">
                    <label for="sekolah">Sekolah</label>
                    <input type="text" name="sekolah" id="sekolah" 
                           class="form-control" value="{{ old('sekolah', $siswa->sekolah) }}" required>
                </div>

                {{-- Jurusan --}}
                <div class="form-group mb-3">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan" 
                           class="form-control" value="{{ old('jurusan', $siswa->jurusan) }}" required>
                </div>

                {{-- Alamat --}}
                <div class="form-group mb-3">
                    <label for="alamat">Alamat Rumah</label>
                    <textarea name="alamat" id="alamat" rows="2" class="form-control">{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>

                {{-- No Telepon --}}
                <div class="form-group mb-3">
                    <label for="telepon">No Telepon</label>
                    <input type="text" name="telepon" id="telepon" 
                           class="form-control" value="{{ old('telepon', $siswa->telepon) }}">
                </div>

                {{-- Jenis Kelamin --}}
                <div class="form-group mb-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
<select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
    <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '')=='L' ? 'selected' : '' }}>Laki-laki</option>
    <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '')=='P' ? 'selected' : '' }}>Perempuan</option>
</select>

                </div>

                {{-- Tempat Tanggal Lahir --}}
                <div class="form-group mb-4">
                    <label for="tempat_lahir">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir" 
                           class="form-control mb-2" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" 
                           class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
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
