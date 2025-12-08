@extends('layouts.adminlte')

@section('title', 'Tempat PKL')

@section('content')
<div class="container pt-4">
    {{-- Header judul dan tombol tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="m-0">Data Tempat PKL</h3>

        @if(Auth::user()->role === 'admin')
        <a href="{{ route('tempat-pkl.create') }}" class="btn" style="background-color: #e0f8f5; color: dark;">
            <i class="fas fa-plus"></i> Tambah Tempat
        </a>
        @endif
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel data --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body table-responsive px-4 py-3">
            <table id="tableTempat" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Tempat PKL</th>
                        <th>Alamat</th>
                        <th>Pembimbing Sekolah</th>
                        <th>Pemimpin Dudika</th>
                        <th>Pembimbing Industri</th>
                        <th>Telepon</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tempat_pkls as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->pembimbing }}</td>
                            <td>{{ $item->nama_pemimpin_dudika }}</td>
                            <td>{{ $item->nama_pembimbing_industri }}</td>
                            <td>{{ $item->telepon }}</td>
                          <td class="text-center">
    <div class="d-flex flex-wrap justify-content-center align-items-center gap-1">
        {{-- Tombol Lihat (semua role bisa) --}}
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('tempat-pkl.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @elseif(Auth::user()->role === 'guru')
            <a href="{{ route('guru.tempat-pkl.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @elseif(Auth::user()->role === 'siswa')
            <a href="{{ route('siswa.tempat-pkl.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @endif

        @if(Auth::user()->role === 'admin')
            {{-- Tombol Edit --}}
            <a href="{{ route('tempat-pkl.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                <i class="fas fa-edit"></i>
            </a>

            {{-- Tombol Hapus --}}
            <form action="{{ route('tempat-pkl.destroy', $item->id) }}" 
                  method="POST" 
                  class="d-inline form-delete"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
        $('#tableTempat').DataTable({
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
