@extends('layouts.adminlte')

@section('title', 'Edit Siswa')

@section('content')
<div class="container">
    <div class="card border border-warning shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="card-title mb-0">Form Edit Siswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="user_id" class="form-label">Nama User</label>
                    <select name="user_id" class="form-control" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $siswa->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="sekolah" class="form-label">Sekolah</label>
                    <input type="text" name="sekolah" class="form-control" value="{{ $siswa->sekolah }}" required>
                </div>

                <div class="form-group mb-4">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="{{ $siswa->jurusan }}" required>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
