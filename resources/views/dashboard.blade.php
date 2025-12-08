@extends('layouts.adminlte')

@section('title', 'Dashboard')

@push('styles')
<style>
    .card-custom {
        color: #333;
        border: none;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-custom a {
        font-weight: bold;
        text-decoration: none;
        color: #00796b;
    }
    .card-custom a:hover {
        text-decoration: underline;
        color: #004d40;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Welcome Message --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow card-custom" style="background-color:#e0f8f5;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4>Selamat Datang, <strong>{{ Auth::user()->name }}</strong>!</h4>
                        <p class="mb-0">Anda login sebagai 
                            <span class="badge badge-info text-uppercase">{{ strtolower(Auth::user()->role) }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                ['title' => 'Data Siswa', 'desc' => 'Lihat Semua Siswa', 'icon' => 'fas fa-user-graduate', 'route' => 'guru.siswa.index'],
                ['title' => 'Tempat PKL', 'desc' => 'Lihat Tempat PKL', 'icon' => 'fas fa-building', 'route' => 'guru.tempat-pkl.index'],
                ['title' => 'Penempatan', 'desc' => 'Atur Tempat Siswa', 'icon' => 'fas fa-map-marker-alt', 'route' => 'guru.penempatan.index'],
                ['title' => 'Laporan', 'desc' => 'Lihat Laporan Siswa', 'icon' => 'fas fa-file-alt', 'route' => 'guru.laporan.index'],
                ['title' => 'Penilaian', 'desc' => 'Beri Nilai Siswa', 'icon' => 'fas fa-star', 'route' => 'guru.penilaian.index'],
            ];
        } elseif ($role === 'siswa') {
            $boxes = [
                ['title' => 'Lihat Tempat PKL', 'desc' => 'Semua Tempat PKL', 'icon' => 'fas fa-building', 'route' => 'siswa.tempat-pkl.index'],
                ['title' => 'Penempatan Saya', 'desc' => 'Tempat Kamu PKL', 'icon' => 'fas fa-map-marker-alt', 'route' => 'siswa.penempatan.index'],
                ['title' => 'Upload Laporan', 'desc' => 'Laporan Mingguan', 'icon' => 'fas fa-upload', 'route' => 'siswa.laporan.create'],
                ['title' => 'Lihat Nilai', 'desc' => 'Nilai Akhir PKL', 'icon' => 'fas fa-chart-line', 'route' => 'siswa.penilaian.index'],
            ];
        }

        $colors = ['#e0f8f5', '#fef9e7', '#fdebd0', '#ebdef0', '#d6eaf8', '#fde2e2'];
    @endphp

  {{-- Quick Actions khusus Admin (pindah ke atas sebelum layout utama) --}}
@if($role === 'admin')
    <div class="card mb-4 shadow" style="background-color:#e0f8f5;">
        <div class="card-header bg-transparent border-0">
            <h5 class="card-title mb-0"><i class="fas fa-bolt text-warning"></i> Quick Actions</h5>
        </div>
        <div class="card-body d-flex flex-wrap">
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-outline-primary mr-2 mb-1">
                <i class="fas fa-user-plus"></i> Tambah User
            </a>
            <a href="{{ route('siswa.create') }}" class="btn btn-sm btn-outline-success mr-2 mb-1">
                <i class="fas fa-user-edit"></i> Tambah Siswa
            </a>
            <a href="{{ route('tempat-pkl.create') }}" class="btn btn-sm btn-outline-info mr-2 mb-1">
                <i class="fas fa-plus-circle"></i> Tambah Tempat PKL
            </a>
            <a href="{{ route('penempatan.create') }}" class="btn btn-sm btn-outline-secondary mr-2 mb-1">
                <i class="fas fa-map-marker-alt"></i> Tambah Penempatan
            </a>
            <a href="{{ route('laporan.create') }}" class="btn btn-sm btn-outline-warning mr-2 mb-1">
                <i class="fas fa-file-alt"></i> Tambah Laporan
            </a>
            <a href="{{ route('penilaian.create') }}" class="btn btn-sm btn-outline-dark mr-2 mb-1">
                <i class="fas fa-star"></i> Tambah Penilaian
            </a>
        </div>
    </div>
@endif


    {{-- Layout utama --}}
    <div class="row justify-content-center">
        <div class="col-12">
            {{-- Grid Card --}}
            <div class="row">
                @foreach($boxes as $box)
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                        <div class="card card-custom shadow h-100" style="background-color: {{ $colors[$loop->index % count($colors)] }}">
                            <div class="card-body text-center">
                                <i class="{{ $box['icon'] }} fa-3x mb-3 text-dark"></i>
                                <h6 class="card-title">{{ $box['title'] }}</h6>
                                <p class="small">{{ $box['desc'] }}</p>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center">
                                <a href="{{ route($box['route']) }}" class="btn btn-sm btn-outline-primary">
                                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Statistik --}}
@if($role === 'admin' || $role === 'guru')
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card shadow-sm" style="background-color: #e0f8f5; border:none;">
            <div class="card-body text-center">
                <h6 class="card-title mb-1">Siswa</h6>
                <h4 class="fw-bold">{{ $stats['total_siswa'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    @if($role === 'admin')
    <div class="col-md-2">
        <div class="card shadow-sm" style="background-color: #fef9e7; border:none;">
            <div class="card-body text-center">
                <h6 class="card-title mb-1">Tempat PKL</h6>
                <h4 class="fw-bold">{{ $stats['total_tempat_pkl'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    @endif
    <div class="col-md-2">
        <div class="card shadow-sm" style="background-color: #ebdef0; border:none;">
            <div class="card-body text-center">
                <h6 class="card-title mb-1">Penempatan</h6>
                <h4 class="fw-bold">{{ $stats['total_penempatan'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card shadow-sm" style="background-color: #d6eaf8; border:none;">
            <div class="card-body text-center">
                <h6 class="card-title mb-1">Laporan</h6>
                <h4 class="fw-bold">{{ $stats['total_laporan'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card shadow-sm" style="background-color: #fde2e2; border:none;">
            <div class="card-body text-center">
                <h6 class="card-title mb-1">Penilaian</h6>
                <h4 class="fw-bold">{{ $stats['total_penilaian'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>


{{-- Chart Laporan --}}
<div class="card mb-4 shadow">
    <div class="card-header bg-transparent border-0">
        <h5 class="card-title mb-0"><i class="fas fa-chart-bar"></i> Grafik Laporan Bulanan</h5>
    </div>
    <div class="card-body">
        <canvas id="laporanChart"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const laporanData = @json(array_values($chartData['laporan_bulanan'] ?? []));
    const laporanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    new Chart(document.getElementById('laporanChart'), {
        type: 'bar',
        data: {
            labels: laporanLabels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: laporanData,
                backgroundColor: '#2dc1ac'
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
@endif


            {{-- Tambahan Konten berdasarkan role --}}
            @if($role === 'guru')
                {{-- Tabel siswa bimbingan --}}
                <div class="card mt-4 shadow">
                    <div class="card-header" style="background-color: #e0f8f5; color:dark;">
                        <h5 class="mb-0"><i class="fas fa-users"></i> Siswa yang Dibimbing</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Tempat PKL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  @forelse($siswaBimbingan ?? [] as $index => $siswa)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $siswa->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $siswa->penempatan->tempat_pkl->nama ?? '-' }}</td>
                                    </tr>
                                  @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada siswa bimbingan</td>
                                    </tr>
                                  @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @elseif($role === 'siswa')
                {{-- Penilaian Siswa --}}
                <div class="card mt-4 shadow">
                    <div class="card-header" style="background-color: #e0f8f5; color: dark;">
                        <h5 class="mb-0"><i class="fas fa-star"></i> Penilaian Saya</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Tempat PKL</th>
                                        <th>Nilai</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   @php
                                        $user = Auth::user();
                                        $siswa = \App\Models\Siswa::where('nama_lengkap', $user->name)->first();
                                        $penilaianSaya = $siswa ? $siswa->penilaian()->latest()->first() : null;
                                   @endphp

                                   @if($penilaianSaya)
                                        <tr>
                                            <td>1</td>
                                            <td>{{ $penilaianSaya->siswa->nama_lengkap ?? '-' }}</td>
                                            <td>{{ $penilaianSaya->siswa->penempatan->tempat_pkl->nama ?? '-' }}</td>
                                            <td>{{ $penilaianSaya->nilai ?? '-' }}</td>
                                            <td>{{ $penilaianSaya->catatan ?? '-' }}</td>
                                        </tr>
                                   @else
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada penilaian</td>
                                        </tr>
                                   @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@stop
