@extends('layouts.adminlte')

@section('title', 'Edit Tempat PKL')

@section('content')
<div class="container">
    <div class="card border border-warning shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="card-title mb-0">Form Edit Tempat PKL</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tempat-pkl.update', $tempat_pkl->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group mb-3">
                    <label for="nama" class="form-label">Nama Tempat</label>
                    <input type="text" name="nama" class="form-control" value="{{ $tempat_pkl->nama }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ $tempat_pkl->alamat }}</textarea>
                </div>

                <div class="form-group mb-4">
                    <label for="pembimbing" class="form-label">Pembimbing</label>
                    <input type="text" name="pembimbing" class="form-control" value="{{ $tempat_pkl->pembimbing }}" required>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('tempat-pkl.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
