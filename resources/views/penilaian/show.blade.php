@extends('layouts.adminlte')

@section('title', 'Detail Penilaian')

@section('content')
<div class="container pt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Detail Penilaian</h3>

        {{-- Tombol kembali sesuai role --}}
        @php
            $backRoute = match(Auth::user()->role) {
                'admin' => route('penilaian.index'),
                'guru'  => route('guru.penilaian.index'),
                'siswa' => route('siswa.penilaian.index'),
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
            <h5 class="mb-0"><i class="fas fa-star"></i> Informasi Penilaian</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    @if(auth()->user()->role !== 'siswa')
                        <tr>
                            <th style="width: 250px;">Nama Siswa</th>
                            <td>{{ $penilaian->siswa->nama_lengkap ?? '-' }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>Pembimbing</th>
                        <td>{{ $penilaian->pembimbing ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nilai</th>
                        <td>{{ $penilaian->nilai ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $penilaian->catatan ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
