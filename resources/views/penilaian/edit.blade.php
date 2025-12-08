@extends('layouts.adminlte')

@section('title', 'Edit Penilaian')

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
                <i class="fas fa-edit me-1"></i> Form Edit Penilaian
            </h5>
        </div>
        <div class="card-body">
            @if(auth()->user()->role === 'guru')
    <form action="{{ route('guru.penilaian.update', $penilaian->id) }}" method="POST">
@else
    <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST">
@endif
    @csrf
    @method('PUT')


                {{-- Nama Siswa --}}
                <div class="form-group mb-3">
                    <label for="siswa_id">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        @foreach($siswa as $s)
                           <option value="{{ $s->id }}" {{ $penilaian->siswa_id == $s->id ? 'selected' : '' }}>
    {{ $s->nama_lengkap }}
</option>

                        @endforeach
                    </select>
                </div>

                {{-- Pembimbing --}}
                <div class="form-group mb-3">
                    <label for="pembimbing">Pembimbing (Guru)</label>
                    <select name="pembimbing" class="form-control" required>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}" {{ $penilaian->pembimbing == $g->id ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nilai --}}
                <div class="form-group mb-3">
                    <label for="nilai">Nilai (0 - 100)</label>
                    <input type="number" name="nilai" class="form-control" min="0" max="100" value="{{ $penilaian->nilai }}" required>
                </div>

                {{-- Catatan --}}
                <div class="form-group mb-4">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3">{{ $penilaian->catatan }}</textarea>
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
