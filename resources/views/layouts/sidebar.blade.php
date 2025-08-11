<aside class="main-sidebar sidebar-light elevation-4 text-lg" style="background-color: #e0f8f5;">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-bold text-dark">PKL Manajemen</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
    @if(Auth::check())
        <a href="#" class="d-block text-dark">{{ Auth::user()->name }}</a>
    @else
        <a href="#" class="d-block text-dark">Guest</a>
    @endif
</div>

        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            @if(auth()->check())
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- =================== ADMIN =================== --}}
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-header text-dark">MENU ADMIN</li>

                        <li class="nav-item">
                            <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Data Siswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('tempat-pkl.index') }}" class="nav-link {{ request()->is('tempat-pkl*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Tempat PKL</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('penempatan.index') }}" class="nav-link {{ request()->is('penempatan*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-map-marker-alt"></i>
                                <p>Penempatan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Laporan Mingguan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('penilaian.index') }}" class="nav-link {{ request()->is('penilaian*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-star"></i>
                                <p>Penilaian</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-cog"></i>
                                <p>Manajemen User</p>
                            </a>
                        </li>

                    {{-- =================== GURU =================== --}}
                    @elseif(Auth::user()->role === 'guru')
                        <li class="nav-header text-dark">MENU GURU</li>

                        <li class="nav-item">
                            <a href="{{ route('guru.siswa.index') }}" class="nav-link {{ request()->routeIs('guru.siswa.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Data Siswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('guru.tempat-pkl.index') }}" class="nav-link {{ request()->routeIs('guru.tempat-pkl.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Tempat PKL</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('guru.penempatan.index') }}" class="nav-link {{ request()->routeIs('guru.penempatan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-map-marker-alt"></i>
                                <p>Penempatan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('guru.laporan.index') }}" class="nav-link {{ request()->routeIs('guru.laporan.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Lihat Laporan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('guru.penilaian.index') }}" class="nav-link {{ request()->routeIs('guru.penilaian.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-star"></i>
                                <p>Penilaian</p>
                            </a>
                        </li>

                    {{-- =================== SISWA =================== --}}
                    @elseif(Auth::user()->role === 'siswa')
                        <li class="nav-header text-dark">MENU SISWA</li>

                        <li class="nav-item">
                            <a href="{{ route('siswa.tempat-pkl.index') }}" class="nav-link {{ request()->routeIs('siswa.tempat-pkl.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Lihat Tempat PKL</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('siswa.penempatan.index') }}" class="nav-link {{ request()->routeIs('siswa.penempatan.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-map-marker-alt"></i>
                                <p>Penempatan Saya</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('siswa.laporan.create') }}" class="nav-link {{ request()->routeIs('siswa.laporan.create') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-upload"></i>
                                <p>Upload Laporan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('siswa.penilaian.index') }}" class="nav-link {{ request()->routeIs('siswa.penilaian.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-star"></i>
                                <p>Lihat Nilai</p>
                            </a>
                        </li>
                    @endif

                </ul>
            @endif
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
