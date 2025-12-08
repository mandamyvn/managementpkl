@extends('layouts.adminlte')

@section('title', 'Data Siswa')

@section('content')
<div class="container pt-4">
    {{-- Header & Tombol --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Data Siswa</h3>
        <div class="d-flex gap-2">
            {{-- Tombol Tambah hanya untuk Admin --}}
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('siswa.create') }}" class="btn" style="background-color: #e0f8f5; color: dark;">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </a>
            @endif

            {{-- Tombol Unduh PDF hanya untuk Guru --}}
            @if(auth()->user()->role === 'guru')
                <a href="{{ route('guru.siswa.export.pdf') }}" target="_blank" class="btn btn-success">
                    <i class="fas fa-file-pdf"></i> Unduh PDF
                </a>
            @endif
        </div>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body table-responsive px-4 py-3">
            <table id="tableSiswa" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width:5%">#</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Telepon</th>
                        <th style="width:20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nis }}</td>
                           <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->telepon }}</td>
                          <td class="text-center">
    <div class="d-flex justify-content-center align-items-center gap-2">
        {{-- Tombol Lihat --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('siswa.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @elseif(auth()->user()->role === 'guru')
            <a href="{{ route('guru.siswa.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @elseif(auth()->user()->role === 'siswa')
            <a href="{{ route('siswa.siswa.show', $item->id) }}" class="btn btn-info btn-sm mr-2 mb-1">
                <i class="fas fa-eye"></i>
            </a>
        @endif

        {{-- Edit & Hapus hanya Admin --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                <i class="fas fa-edit"></i> 
            </a>
            <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" 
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
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data ditemukan.</td>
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
            order: [[1, 'asc']], // urut default kolom NIS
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
