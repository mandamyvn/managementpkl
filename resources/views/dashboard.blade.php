@extends('layouts.adminlte')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* Base Card Style */
    .card-light-mint {
        background-color: #e0f8f5;
        color: #333;
        transition: all 0.3s ease;
        border: none;
        border-radius: 10px;
    }
    .card-light-mint:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .badge-mint {
        background-color: #a3e4d7;
        color: #000;
    }
    .card-light-mint a {
        color: #00796b;
        font-weight: bold;
        transition: all 0.2s ease;
    }
    .card-light-mint:hover .card-footer a {
        color: #00574b;
    }
    .card-light-mint a:hover {
        text-decoration: underline;
    }

    /* Timeline Style */
    .timeline {
        list-style: none;
        padding: 0;
        position: relative;
    }
    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
        left: 20px;
        margin-left: -1.5px;
    }
    .timeline > li {
        position: relative;
        margin-bottom: 15px;
    }
    .timeline > li:before {
        content: '';
        position: absolute;
        left: 20px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #4e73df;
        margin-left: -5px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .card-light-mint {
            margin-bottom: 15px;
        }
        .card-light-mint:hover {
            transform: none;
        }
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
            <div class="col-sm-6 text-right">
                <span class="badge badge-info">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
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
                            <span class="mx-2">|</span>
                            <i class="far fa-calendar-alt"></i> Hari ke-{{ \Carbon\Carbon::now()->day }} bulan ini
                        </p>
                    </div>
                    <div>
                        <i class="fas fa-user-circle text-info" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions for Admin --}}
@if(Auth::user()->role === 'admin')
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-light-mint shadow"> {{-- Ubah class card menjadi card-light-mint --}}
            <div class="card-header bg-transparent border-0"> {{-- Ubah header menjadi transparan --}}
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt text-warning"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap">
                    <a href="{{ route('users.create') }}" class="btn btn-outline-primary m-2">
                        <i class="fas fa-user-plus"></i> Tambah User
                    </a>
                    <a href="{{ route('siswa.create') }}" class="btn btn-outline-success m-2">
                        <i class="fas fa-user-edit"></i> Tambah Siswa
                    </a>
                    <a href="{{ route('tempat-pkl.create') }}" class="btn btn-outline-info m-2">
                        <i class="fas fa-plus-circle"></i> Tambah Tempat
                    </a>
                    <a href="{{ route('penempatan.create') }}" class="btn btn-outline-secondary m-2">
                        <i class="fas fa-map-marker-alt"></i> Buat Penempatan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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
                    ['title' => 'Penilaian', 'desc' => 'Beri Nilai Siswa', 'icon' => 'fas fa-star', 'route' => 'guru.penilaian.index'],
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
@stop

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // PKL Statistics Chart
    const pklCtx = document.getElementById('pklChart').getContext('2d');
    new Chart(pklCtx, {
        type: 'doughnut',
        data: {
            labels: ['Siswa Terdaftar', 'Sudah Penempatan', 'Belum Penempatan'],
            datasets: [{
                data: @json($chartData['pkl']),
                backgroundColor: ['#4e73df', '#1cc88a', '#e74a3b'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#be2617'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
    let label = context.label || '';
    let value = context.raw || 0;
    let total = context.dataset.data.reduce((a, b) => a + b, 0);
    let percentage = Math.round((value / total) * 100);
    return `${label}: ${value} (${percentage}%)`;
}

                    }
                }
            }
        }
    });

    // Laporan Progress Chart
    const laporanCtx = document.getElementById('laporanChart').getContext('2d');
    new Chart(laporanCtx, {
        type: 'bar',
        data: {
            labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            datasets: [{
                label: 'Laporan Diserahkan',
                data: @json($chartData['laporan']),
                backgroundColor: '#36b9cc',
                borderColor: '#36b9cc',
                borderWidth: 1
            }],
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Persentase (%)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Minggu PKL'
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ${context.dataset.label}: ${context.raw}%;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush