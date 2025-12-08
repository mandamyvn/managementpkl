@extends('layouts.adminlte')

@section('title', 'Penempatan PKL')

@section('content')
<div class="container pt-4">
    {{-- Header & Tombol Tambah --}}
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="m-0">Data Penempatan PKL</h3>

    {{-- Tombol Tambah untuk Admin --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('penempatan.create') }}" class="btn" style="background-color: #e0f8f5; color: dark;">
            <i class="fas fa-plus"></i> Tambah Penempatan
        </a>
    @endif

    {{-- Tombol Unduh PDF untuk Guru --}}
    @if(auth()->user()->role === 'guru')
        <a href="{{ route('guru.penempatan.export.pdf') }}" target="_blank" class="btn btn-success">
            <i class="fas fa-file-pdf"></i> Unduh PDF
        </a>
    @endif
</div>


    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0 px-4 py-3">
            <table id="tablePenempatan" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Nama Siswa</th>
                        <th>Tempat PKL</th>
                         <th>Guru Pembimbing</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penempatan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->nama_lengkap }}</td>
                            <td>{{ $item->tempat_pkl?->nama }}</td>
                            <td>{{ $item->guru?->name }}</td>
                            <td>{{ $item->tgl_mulai }}</td>
                            <td>{{ $item->tgl_selesai }}</td>
                            <td class="text-center">
    <div class="d-flex flex-wrap justify-content-center align-items-center">
       {{-- Tombol View --}}
@if(auth()->user()->role === 'admin')
    <a href="{{ route('penempatan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
        <i class="fas fa-eye"></i>
    </a>
@elseif(auth()->user()->role === 'guru')
    <a href="{{ route('guru.penempatan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
        <i class="fas fa-eye"></i>
    </a>
    @elseif(auth()->user()->role === 'siswa')
    <a href="{{ route('siswa.penempatan.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
        <i class="fas fa-eye"></i>
    </a>
@endif


        {{-- Tombol Edit --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('penempatan.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                <i class="fas fa-edit"></i>
            </a>
        @elseif(auth()->user()->role === 'guru')
            <a href="{{ route('guru.penempatan.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                <i class="fas fa-edit"></i>
            </a>
        @endif

        {{-- Tombol Hapus hanya untuk admin --}}
        @if(auth()->user()->role === 'admin')
            <form action="{{ route('penempatan.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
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
        $('#tablePenempatan').DataTable({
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
