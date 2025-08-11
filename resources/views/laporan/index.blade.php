@extends('layouts.adminlte')

@section('title', 'Laporan Mingguan')

@section('content')
<div class="container pt-4">
    {{-- Header dan Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Laporan Mingguan</h3>
        
   @php $role = Auth::user()->role; @endphp

@if($role === 'admin')
    <a href="{{ route('laporan.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Laporan
    </a>
@endif

@if($role === 'siswa')
    @if($isSiswaSudahLapor)
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle"></i> Anda sudah mengisi laporan untuk minggu ini. Tidak dapat menambah laporan lagi.
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @else
      
    @endif
@endif




    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Notifikasi Error --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif


    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0 px-4 py-3">
            <table id="tableLaporan" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Nama Siswa</th>
                        <th>Minggu ke</th>
                        <th>Catatan</th>
                        @if(Auth::user()->role === 'admin')
                            <th style="width: 20%">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->user->name }}</td>
                            <td>{{ $item->minggu_ke }}</td>
                            <td>{{ $item->catatan }}</td>

                            @if(Auth::user()->role === 'admin')
                                <td class="text-center">
                                    <div class="d-flex flex-wrap justify-content-center align-items-center">
                                        <a href="{{ route('laporan.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('laporan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm mb-1">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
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
