@extends('layouts.adminlte')

@section('title', 'Detail Penempatan')

@section('content')
<div class="container pt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Detail Penempatan PKL</h3>

        {{-- Tombol kembali sesuai role --}}
        @php
            $backRoute = match(Auth::user()->role) {
                'admin' => route('penempatan.index'),
                'guru'  => route('guru.penempatan.index'),
                'siswa' => route('siswa.penempatan.index'),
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
            <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Informasi Penempatan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <tr>
                        <th style="width: 250px;">Nama Siswa</th>
                        <td>{{ $penempatan->siswa->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Tempat PKL</th>
                        <td>{{ $penempatan->tempat_pkl?->nama }}</td>
                    </tr>
                    <tr>
                        <th>Guru Pembimbing</th>
                        <td>{{ $penempatan->guru?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ \Carbon\Carbon::parse($penempatan->tgl_mulai)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td>{{ \Carbon\Carbon::parse($penempatan->tgl_selesai)->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
