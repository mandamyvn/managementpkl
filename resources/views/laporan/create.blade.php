@extends('layouts.adminlte')

@section('title', 'Tambah Laporan')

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
            <h5 class="card-title mb-0"><i class="fas fa-file-alt me-1"></i> Form Tambah Laporan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.laporan.store') }}" method="POST">
                @csrf

                {{-- Input Nama Siswa --}}
                @if(auth()->user()->role === 'siswa')
                    <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">
                    <div class="form-group mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" class="form-control" value="{{ $siswa->user->name }}" readonly>
                    </div>
                @else
                    <div class="form-group mb-3">
                        <label for="siswa_id">Nama Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id }}">{{ $s->user?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                {{-- Input Minggu --}}
                <div class="form-group mb-3">
                    <label for="minggu_ke">Minggu ke-</label>
                    <input type="number" name="minggu_ke" class="form-control" min="1" required>
                </div>

                {{-- Input Catatan --}}
                <div class="form-group mb-4">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('siswa.laporan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
