@extends('layouts.adminlte')

@section('title', 'Edit Laporan')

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
<div class="container">
    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-file-alt me-1"></i> Form Edit Laporan
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Input Nama Siswa --}}
                @if(auth()->user()->role === 'siswa')
                    <input type="hidden" name="siswa_id" value="{{ $laporan->siswa_id }}">
                    <div class="form-group mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" class="form-control" value="{{ $laporan->siswa->nama_lengkap }}" readonly>
                    </div>
                @else
                    <div class="form-group mb-3">
                        <label for="siswa_id">Nama Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id }}" {{ $laporan->siswa_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                {{-- Tanggal Laporan --}}
                <div class="form-group mb-3">
                    <label for="tanggal_laporan">Tanggal Laporan</label>
                    <input type="date" name="tanggal_laporan" class="form-control" 
                           value="{{ $laporan->tanggal_laporan }}" required>
                </div>

                {{-- Tempat PKL --}}
                <div class="form-group mb-3">
                    <label for="tempat_pkl">Tempat PKL</label>
                    <input type="text" name="tempat_pkl" class="form-control" 
                           value="{{ $laporan->tempat_pkl }}" required>
                </div>

                {{-- Nama Instruktur --}}
                <div class="form-group mb-3">
                    <label for="nama_instruktur">Nama Instruktur</label>
                    <input type="text" name="nama_instruktur" class="form-control" 
                           value="{{ $laporan->nama_instruktur }}" required>
                </div>

                {{-- Nama Guru Pembimbing --}}
                <div class="form-group mb-3">
                    <label for="nama_guru_pembimbing">Nama Guru Pembimbing</label>
                    <input type="text" name="nama_guru_pembimbing" class="form-control" 
                           value="{{ $laporan->nama_guru_pembimbing }}" required>
                </div>

                {{-- Nama Proyek --}}
                <div class="form-group mb-3">
                    <label for="nama_proyek">Nama Proyek</label>
                    <input type="text" name="nama_proyek" class="form-control" 
                           value="{{ $laporan->nama_proyek }}" required>
                </div>

                {{-- Perencanaan --}}
                <div class="form-group mb-3">
                    <label for="perencanaan">Perencanaan</label>
                    <textarea name="perencanaan" class="form-control" rows="3" required>{{ $laporan->perencanaan }}</textarea>
                </div>

                {{-- Pelaksanaan --}}
                <div class="form-group mb-3">
                    <label for="pelaksanaan">Pelaksanaan</label>
                    <textarea name="pelaksanaan" class="form-control" rows="3" required>{{ $laporan->pelaksanaan }}</textarea>
                </div>

                {{-- Hasil --}}
                <div class="form-group mb-3">
                    <label for="hasil">Hasil</label>
                    <textarea name="hasil" class="form-control" rows="3" required>{{ $laporan->hasil }}</textarea>
                </div>

                {{-- Minggu ke --}}
                <div class="form-group mb-3">
                    <label for="minggu_ke">Minggu ke-</label>
                    <input type="number" name="minggu_ke" class="form-control" min="1" value="{{ $laporan->minggu_ke }}" required>
                </div>

                {{-- Catatan --}}
                <div class="form-group mb-4">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="4" required>{{ $laporan->catatan }}</textarea>
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
