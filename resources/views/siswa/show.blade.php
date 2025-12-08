@extends('layouts.adminlte')

@section('title', 'Detail Siswa')

@section('content')
<div class="container pt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Detail Siswa</h3>

        {{-- Tombol kembali sesuai role --}}
        @php
            $backRoute = match(Auth::user()->role) {
                'admin' => route('siswa.index'),
                'guru'  => route('guru.siswa.index'),
                'siswa' => route('siswa.siswa.show', auth()->user()->id),
                default => url('/dashboard'),
            };
        @endphp

        <a href="{{ $backRoute }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Card Detail --}}
    <div class="card shadow-sm border-0">
        <div class="card-header" style="background-color: #e0f8f5; color: dark;">
            <h5 class="mb-0"><i class="fas fa-user-graduate"></i> Informasi Siswa</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <tr>
                        <th style="width: 250px;">NIS</th>
                        <td>{{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                         <td>{{ $siswa->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Sekolah</th>
                        <td>{{ $siswa->sekolah }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>{{ $siswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $siswa->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $siswa->telepon }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <th>Tempat Lahir</th>
                        <td>{{ $siswa->tempat_lahir }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
