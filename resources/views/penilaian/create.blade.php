@extends('layouts.adminlte')

@section('title', 'Tambah Penilaian')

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
                <i class="fas fa-star me-1"></i> Form Tambah Penilaian
            </h5>
        </div>
        <div class="card-body">
            @if(auth()->user()->role === 'guru')
    <form action="{{ route('guru.penilaian.store') }}" method="POST">
@else
    <form action="{{ route('penilaian.store') }}" method="POST">
@endif

                @csrf

                <div class="form-group mb-3">
                    <label for="siswa_id" class="form-label">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
<option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="pembimbing" class="form-label">Nama Pembimbing</label>
                    <select name="pembimbing" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Pembimbing --</option>
                        @foreach($pembimbing as $nama)
                            <option value="{{ $nama }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="nilai" class="form-label">Nilai (0 - 100)</label>
                    <input type="number" name="nilai" class="form-control" min="0" max="100" required placeholder="Masukkan Nilai">
                </div>

                <div class="form-group mb-4">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan (opsional)"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
