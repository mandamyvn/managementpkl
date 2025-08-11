@extends('layouts.adminlte')

@section('title', 'Data Siswa')

@section('content')
<div class="container pt-4">
    {{-- Header & Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Data Siswa</h3>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Siswa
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
            <table id="tableSiswa" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Nama</th>
                        <th>Sekolah</th>
                        <th>Jurusan</th>
                        @if(auth()->user()->role === 'admin')
                            <th style="width: 20%">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user?->name }}</td>
                            <td>{{ $item->sekolah }}</td>
                            <td>{{ $item->jurusan }}</td>
                            @if(auth()->user()->role === 'admin')
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center align-items-center">
                                    <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm mb-1">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center text-muted">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tableSiswa').DataTable({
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
