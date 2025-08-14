@extends('layouts.adminlte')

@section('title', 'Manajemen User')

@push('styles')
<style>
    /* Alert custom warna hijau toska */
    .alert-tosca {
        background-color: #2dc1ac;
        color: white;
        border-color: #26a493;
    }
    .alert-tosca .close {
        color: white;
        opacity: 0.8;
    }
    .alert-tosca .close:hover {
        opacity: 1;
    }
</style>
@endpush

@section('content')
<div class="container pt-4">
    {{-- Header & Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="m-0">Manajemen User</h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah User
        </a>
    </div>

    {{-- Notifikasi sukses & hapus --}}
    @if(session('success'))
        <div class="alert alert-tosca alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0 px-4 py-3">
            <table id="tableUser" class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center align-items-center">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm mr-2 mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline form-delete">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i> Hapus
    </button>
</form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data user ditemukan.</td>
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
        $('#tableUser').DataTable({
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
