@extends('layouts.adminlte')

@section('title', 'Tempat PKL')

@section('content')
<div class="container pt-4">
    {{-- Header judul dan tombol tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="m-0">Data Tempat PKL</h3>

        @if(Auth::user()->role === 'admin')
        <a href="{{ route('tempat-pkl.create') }}" class="btn btn-primary">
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
                        <th>Pembimbing</th>
                        @if(Auth::user()->role === 'admin')
                            <th style="width: 20%">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tempat_pkls as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->pembimbing }}</td>
                            @if(Auth::user()->role === 'admin')
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center align-items-center">
                                    <a href="{{ route('tempat-pkl.edit', $item->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('tempat-pkl.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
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
