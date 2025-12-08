@extends('layouts.adminlte')

@section('title', 'Laporan Mingguan')

@section('content')
<div class="container pt-4">
    {{-- Header dan Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Laporan Mingguan</h3>

         @if(Auth::user()->role === 'guru')
    <a href="{{ route('guru.laporan.pdf') }}" 
       class="btn btn-success btn-sm" target="_blank">
        <i class="fas fa-file-pdf"></i> Unduh PDF
    </a>
@endif

        
        @php $role = Auth::user()->role; @endphp

        @if($role === 'admin')
            <a href="{{ route('laporan.create') }}" class="btn mb-3" style="background-color: #e0f8f5; color: dark;">
                <i class="fas fa-plus"></i> Tambah Laporan
            </a>
        @endif

        @if($role === 'siswa')
            @if($isSiswaSudahLapor)
                <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                    <i class="fas fa-info-circle"></i> Anda sudah mengisi laporan untuk minggu ini.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @else
                <a href="{{ route('siswa.laporan.create') }}" class="btn mb-3" style="background-color: #e0f8f5; color: dark;">
                    <i class="fas fa-plus"></i> Tambah Laporan
                </a>
            @endif
        @endif
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table id="tableLaporan" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Siswa</th>
                        <th>Minggu ke</th>
                        <th>Tempat PKL</th>
                        <th>Catatan</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->nama_lengkap }}</td>
                            <td>{{ $item->minggu_ke }}</td>
                            <td>{{ $item->tempat_pkl }}</td>
                            <td>{{ $item->catatan }}</td>
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center align-items-center">
                                    {{-- Tombol Lihat (semua role bisa) --}}
                                    @if($role === 'admin')
                                        <a href="{{ route('laporan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @elseif($role === 'guru')
                                        <a href="{{ route('guru.laporan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @elseif($role === 'siswa')
                                        <a href="{{ route('siswa.laporan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endif

                                    {{-- Edit & Delete: admin + siswa --}}
                                    @if(in_array($role, ['admin', 'siswa']))
                                        <a href="{{ route('laporan.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('laporan.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tableLaporan').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[1, 'asc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Data kosong",
                infoFiltered: "(disaring dari _MAX_ total data)"
            }
        });
    });
</script>
@endpush
