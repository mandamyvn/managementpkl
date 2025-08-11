@extends('layouts.adminlte')

@section('title', 'Dashboard')

@push('styles')
<style>
    .card-light-mint {
        background-color: #e0f8f5;
        color: #333;
    }
    .badge-mint {
        background-color: #a3e4d7;
        color: #000;
    }
    .card-light-mint a {
        color: #00796b;
        font-weight: bold;
    }
    .card-light-mint a:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content_header')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-tachometer-alt text-primary"></i>
                    Dashboard {{ ucfirst(Auth::user()->role) }}
                </h1>
            </div>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    {{-- Welcome Message --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-light-mint shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4>Selamat Datang, <strong>{{ Auth::user()->name }}</strong>!</h4>
                        <p class="mb-0">Anda login sebagai 
                            <span class="badge badge-mint text-uppercase">{{ strtolower(Auth::user()->role) }}</span>
                        </p>
                    </div>
                    <div>
                        <i class="fas fa-user-circle text-info" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Boxes --}}
    <div class="row">
        @php
            $role = Auth::user()->role;
            $boxes = [];

            if ($role === 'admin') {
                $boxes = [
                    ['title' => 'Data Siswa', 'desc' => 'Kelola Siswa', 'icon' => 'fas fa-user-graduate', 'route' => 'siswa.index'],
                    ['title' => 'Tempat PKL', 'desc' => 'Kelola Tempat', 'icon' => 'fas fa-building', 'route' => 'tempat-pkl.index'],
                    ['title' => 'Manajemen User', 'desc' => 'Kelola Akun Pengguna', 'icon' => 'fas fa-users-cog', 'route' => 'users.index'],
                    ['title' => 'Penempatan', 'desc' => 'Atur Penempatan', 'icon' => 'fas fa-map-marker-alt', 'route' => 'penempatan.index'],
                    ['title' => 'Laporan', 'desc' => 'Laporan Mingguan', 'icon' => 'fas fa-file-alt', 'route' => 'laporan.index'],
                    ['title' => 'Penilaian', 'desc' => 'Nilai PKL', 'icon' => 'fas fa-star', 'route' => 'penilaian.index'],
                ];
            } elseif ($role === 'guru') {
                $boxes = [
                    ['title' => 'Laporan', 'desc' => 'Lihat Laporan Siswa', 'icon' => 'fas fa-file-alt', 'route' => 'guru.laporan.index'],
                    ['title' => 'Penilaian', 'desc' => 'Beri Nilai Siswa', 'icon' => 'fas fa-clipboard-check', 'route' => 'guru.penilaian.index'],
                    ['title' => 'Data Siswa', 'desc' => 'Lihat Semua Siswa', 'icon' => 'fas fa-user-graduate', 'route' => 'guru.siswa.index'],
                    ['title' => 'Tempat PKL', 'desc' => 'Lihat Tempat PKL', 'icon' => 'fas fa-building', 'route' => 'guru.tempat-pkl.index'],
                    ['title' => 'Penempatan', 'desc' => 'Atur Tempat Siswa', 'icon' => 'fas fa-map-marker-alt', 'route' => 'guru.penempatan.index'],
                ];
            } elseif ($role === 'siswa') {
                $boxes = [
                    ['title' => 'Lihat Tempat PKL', 'desc' => 'Semua Tempat PKL', 'icon' => 'fas fa-building', 'route' => 'siswa.tempat-pkl.index'],
                    ['title' => 'Penempatan Saya', 'desc' => 'Tempat Kamu PKL', 'icon' => 'fas fa-map-marker-alt', 'route' => 'siswa.penempatan.index'],
                    ['title' => 'Upload Laporan', 'desc' => 'Laporan Mingguan', 'icon' => 'fas fa-upload', 'route' => 'siswa.laporan.create'],
                    ['title' => 'Lihat Nilai', 'desc' => 'Nilai Akhir PKL', 'icon' => 'fas fa-chart-line', 'route' => 'siswa.penilaian.index'],
                ];
            }
        @endphp

        @foreach($boxes as $box)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card card-light-mint shadow h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <i class="{{ $box['icon'] }} fa-3x me-3 text-dark"></i>
                            <div>
                                <h5 class="card-title mb-1">{{ $box['title'] }}</h5>
                                <p class="card-text">{{ $box['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <a href="{{ route($box['route']) }}" class="stretched-link">
                            Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@stop
