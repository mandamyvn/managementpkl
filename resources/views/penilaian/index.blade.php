@extends('layouts.adminlte')

@section('title', 'Penilaian Siswa')

@section('content')
<div class="container pt-4">
    {{-- Header & Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Penilaian Siswa</h3>
       @if(auth()->user()->role === 'guru')
    <a href="{{ route('guru.penilaian.create') }}" class="btn" style="background-color: #e0f8f5; color: dark;">
        <i class="fas fa-plus"></i> Tambah Penilaian
    </a>
@elseif(auth()->user()->role === 'admin')
    <a href="{{ route('penilaian.create') }}" class="btn" style="background-color: #e0f8f5; color: dark;">
        <i class="fas fa-plus"></i> Tambah Penilaian
    </a>

     @elseif(auth()->user()->role === 'siswa')
   <a href="{{ route('siswa.penilaian.pdf') }}" target="_blank" class="btn btn-success">
    <i class="fas fa-file-pdf"></i> Unduh Penilaian
</a>
@endif



    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0 px-4 py-3">
            <table id="tablePenilaian" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        @if(auth()->user()->role !== 'siswa')
                            <th>Nama Siswa</th>
                        @endif
                        <th>Pembimbing</th>
                        <th>Nilai</th>
                        <th>Catatan</th>
                      <th style="width: 20%">Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($penilaian as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            @if(auth()->user()->role !== 'siswa')
                                <td>{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                            @endif

                            <td>{{ $item->pembimbing ?? '-' }}</td>
                            <td>{{ $item->nilai ?? '-' }}</td>
                            <td>{{ $item->catatan ?? '-' }}</td>

                           
<td class="text-center">
    {{-- View untuk semua role --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('penilaian.show', $item->id) }}" class="btn btn-info btn-sm me-2">
            <i class="fas fa-eye"></i>
        </a>
    @elseif(auth()->user()->role === 'guru')
        <a href="{{ route('guru.penilaian.show', $item->id) }}" class="btn btn-info btn-sm me-2">
            <i class="fas fa-eye"></i>
        </a>
    @elseif(auth()->user()->role === 'siswa')
        <a href="{{ route('siswa.penilaian.show', $item->id) }}" class="btn btn-info btn-sm me-2">
            <i class="fas fa-eye"></i>
        </a>
    @endif

    {{-- Edit hanya untuk guru & admin --}}
    @if(auth()->user()->role === 'guru')
        <a href="{{ route('guru.penilaian.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">
            <i class="fas fa-edit"></i> 
        </a>
    @elseif(auth()->user()->role === 'admin')
        <a href="{{ route('penilaian.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">
            <i class="fas fa-edit"></i> 
        </a>
    @endif

    {{-- Hapus hanya untuk admin --}}
    @if(auth()->user()->role === 'admin')
        <form action="{{ route('penilaian.destroy', $item->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> 
            </button>
        </form>
    @endif
</td>




                        
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role !== 'siswa' ? 6 : 4 }}" class="text-center text-muted">
                                Tidak ada data penilaian.
                            </td>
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
        $('#tablePenilaian').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[{{ auth()->user()->role !== 'siswa' ? 1 : 0 }}, 'asc']],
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
