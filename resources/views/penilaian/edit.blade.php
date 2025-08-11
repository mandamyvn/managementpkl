@extends('layouts.adminlte')

@section('title', 'Edit Penilaian')

@section('content')
<div class="container">
    <div class="card border border-warning shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="card-title mb-0">Form Edit Penilaian</h5>
        </div>
        <div class="card-body">
            @php
                $prefix = auth()->user()->role === 'admin' ? '' : 'guru.';
            @endphp

            <form action="{{ route($prefix.'penilaian.update', $penilaian->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Siswa --}}
                <div class="form-group mb-3">
                    <label for="siswa_id">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ $penilaian->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->user?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pembimbing --}}
                <div class="form-group mb-3">
                    <label for="pembimbing_id">Pembimbing (Guru)</label>
                    <select name="pembimbing_id" class="form-control" required>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}" {{ $penilaian->pembimbing_id == $g->id ? 'selected' : '' }}>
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
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route($prefix.'penilaian.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
