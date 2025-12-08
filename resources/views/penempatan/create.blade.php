@extends('layouts.adminlte')

@section('title', 'Tambah Penempatan')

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
                <i class="fas fa-map-marker-alt me-1"></i> Form Tambah Penempatan
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('penempatan.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
    <label for="siswa_id">Nama Siswa</label>
    <select name="siswa_id" class="form-control" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach($siswa as $s)
            <option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>
        @endforeach
    </select>
</div>


                <div class="form-group mb-3">
                    <label for="tempat_pkl_id">Tempat PKL</label>
                    <select name="tempat_pkl_id" class="form-control" required>
                        <option value="">-- Pilih Tempat --</option>
                        @foreach($tempat_pkl as $t)
                            <option value="{{ $t->id }}">{{ $t->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
    <label for="guru_id">Pilih Guru Pembimbing</label>
    <select name="guru_id" id="guru_id" class="form-control" required>
        <option value="">-- Pilih Guru --</option>
        @foreach($guru as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
        @endforeach
    </select>
</div>


                <div class="form-group mb-3">
                    <label for="tgl_mulai">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control" required>
                </div>

                <div class="form-group mb-4">
                    <label for="tgl_selesai">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('penempatan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
