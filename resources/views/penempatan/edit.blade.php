@extends('layouts.adminlte')

@section('title', 'Edit Penempatan')

@section('content')
<div class="container">
    <div class="card border border-warning shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="card-title mb-0">Form Edit Penempatan</h5>
        </div>
        <div class="card-body">
            <form action="{{ auth()->user()->role === 'guru' 
                ? route('guru.penempatan.update', $penempatan->id) 
                : route('penempatan.update', $penempatan->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group mb-3">
                    <label for="siswa_id">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ $penempatan->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->user?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="tempat_pkl_id">Tempat PKL</label>
                    <select name="tempat_pkl_id" class="form-control" required>
                        @foreach($tempat_pkl as $t)
                            <option value="{{ $t->id }}" {{ $penempatan->tempat_pkl_id == $t->id ? 'selected' : '' }}>
                                {{ $t->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="tgl_mulai">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ $penempatan->tgl_mulai }}" required>
                </div>

                <div class="form-group mb-4">
                    <label for="tgl_selesai">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ $penempatan->tgl_selesai }}" required>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ auth()->user()->role === 'guru' 
                    ? route('guru.penempatan.index') 
                    : route('penempatan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
