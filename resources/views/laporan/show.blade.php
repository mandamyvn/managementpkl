@extends('layouts.adminlte')

@section('title', 'Detail Laporan Mingguan')

@section('content')
<div class="container pt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Detail Laporan Mingguan</h3>

        {{-- Tombol kembali sesuai role --}}
        @php
            $backRoute = match(Auth::user()->role) {
                'admin' => route('laporan.index'),
                'guru'  => route('guru.laporan.index'),
                'siswa' => route('siswa.laporan.index'),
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
            <h5 class="mb-0"><i class="fas fa-file-alt"></i> Informasi Laporan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <tr>
                        <th style="width: 250px;">Nama Siswa</th>
                        <td>{{ $laporan->siswa->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Minggu ke</th>
                        <td>{{ $laporan->minggu_ke }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Laporan</th>
                        <td>{{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tempat PKL</th>
                        <td>{{ $laporan->tempat_pkl }}</td>
                    </tr>
                    <tr>
                        <th>Nama Instruktur</th>
                        <td>{{ $laporan->nama_instruktur }}</td>
                    </tr>
                    <tr>
                        <th>Nama Guru Pembimbing</th>
                        <td>{{ $laporan->nama_guru_pembimbing }}</td>
                    </tr>
                    <tr>
                        <th>Nama Proyek</th>
                        <td>{{ $laporan->nama_proyek }}</td>
                    </tr>
                    <tr>
                        <th>Perencanaan</th>
                        <td>{{ $laporan->perencanaan }}</td>
                    </tr>
                    <tr>
                        <th>Pelaksanaan</th>
                        <td>{{ $laporan->pelaksanaan }}</td>
                    </tr>
                    <tr>
                        <th>Hasil</th>
                        <td>{{ $laporan->hasil }}</td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $laporan->catatan }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
