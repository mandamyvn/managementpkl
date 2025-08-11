@extends('layouts.adminlte')

@section('title', 'Edit Laporan')

@section('content')
<div class="container">
    <div class="card border border-warning shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="card-title mb-0">Form Edit Laporan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="siswa_id">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ $laporan->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->user?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="minggu_ke">Minggu ke-</label>
                    <input type="number" name="minggu_ke" class="form-control" value="{{ $laporan->minggu_ke }}" required>
                </div>

                <div class="form-group mb-4">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="4" required>{{ $laporan->catatan }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
