@extends('layouts.adminlte')

@section('title', 'Tambah Siswa')

@push('styles')
<style>
    .card-custom {
        background-color: #b3e0d9;
        border: 1px solid #b3e0d9;
    }
    .card-custom .card-header {
        background-color: #e0f8f5;
        color: dark;
    }
    .form-control:focus {
        border-color: #e0f8f5;
        box-shadow: 0 0 0 0.1rem rgba(45, 193, 172, 0.25);
    }
    .btn-primary {
        background-color: #b3e0d9;
        border-color: #b3e0d9;
         color: black;        /* teks jadi hitam */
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
                <i class="fas fa-user-plus me-1"></i> Form Tambah Siswa
            </h5>
        </div>
        <div class="card-body">

            {{-- Tampilkan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf

               {{-- Nama Lengkap --}}
<div class="form-group mb-3">
    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" id="nama_lengkap" 
           class="form-control" value="{{ old('nama_lengkap') }}" 
           placeholder="Masukkan nama lengkap" required>
</div>


                {{-- NIS --}}
                <div class="form-group mb-3">
                    <label for="nis">NIS</label>
                    <input type="text" name="nis" id="nis" class="form-control" 
                           value="{{ old('nis') }}" placeholder="Masukkan NIS" required>
                </div>

                {{-- Sekolah --}}
                <div class="form-group mb-3">
                    <label for="sekolah">Sekolah</label>
                    <input type="text" name="sekolah" id="sekolah" 
                           class="form-control" value="{{ old('sekolah') }}" 
                           placeholder="Masukkan nama sekolah" required>
                </div>

                {{-- Jurusan --}}
                <div class="form-group mb-3">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan" 
                           class="form-control" value="{{ old('jurusan') }}" 
                           placeholder="Masukkan jurusan" required>
                </div>

                {{-- Alamat --}}
                <div class="form-group mb-3">
                    <label for="alamat">Alamat Rumah</label>
                    <textarea name="alamat" id="alamat" rows="2" class="form-control" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                </div>

                {{-- No Telepon --}}
                <div class="form-group mb-3">
                    <label for="telepon">No Telepon</label>
                    <input type="text" name="telepon" id="telepon" 
                           class="form-control" value="{{ old('telepon') }}" 
                           placeholder="Masukkan nomor telepon">
                </div>

                {{-- Jenis Kelamin --}}
                <div class="form-group mb-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- Tempat Tanggal Lahir --}}
                <div class="form-group mb-4">
                    <label for="tempat_lahir">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir" 
                           class="form-control mb-2" value="{{ old('tempat_lahir') }}" 
                           placeholder="Masukkan tempat lahir">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" 
                           class="form-control" value="{{ old('tanggal_lahir') }}">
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
