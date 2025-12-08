@extends('layouts.adminlte')

@section('title', 'Detail Tempat PKL')

@section('content')
<div class="container pt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Detail Tempat PKL</h3>

        {{-- Tombol kembali sesuai role --}}
        @php
            $backRoute = match(Auth::user()->role) {
                'admin' => route('tempat-pkl.index'),
                'guru'  => route('guru.tempat-pkl.index'),
                'siswa' => route('siswa.tempat-pkl.index'),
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
            <h5 class="mb-0"><i class="fas fa-building"></i> Informasi Tempat PKL</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <tr>
                        <th style="width: 250px;">Nama Tempat PKL</th>
                        <td>{{ $tempatPkl->nama }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $tempatPkl->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Pembimbing Sekolah</th>
                        <td>{{ $tempatPkl->pembimbing }}</td>
                    </tr>
                    <tr>
                        <th>Pemimpin Dudika</th>
                        <td>{{ $tempatPkl->nama_pemimpin_dudika }}</td>
                    </tr>
                    <tr>
                        <th>Pembimbing Industri</th>
                        <td>{{ $tempatPkl->nama_pembimbing_industri }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $tempatPkl->telepon }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
