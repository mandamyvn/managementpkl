<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan Siswa Bimbingan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2 align="center">Rekap Laporan Siswa Bimbingan</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Siswa</th>
                <th>Minggu ke</th>
                <th>Tanggal</th>
                <th>Tempat PKL</th>
                <th>Instruktur</th>
                <th>Guru Pembimbing</th>
                <th>Nama Proyek</th>
                <th>Perencanaan</th>
                <th>Pelaksanaan</th>
                <th>Hasil</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $index => $lap)
                <tr>
                    <td>{{ $index + 1 }}</td>
                   <td>{{ $lap->siswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $lap->minggu_ke }}</td>
                    <td>{{ $lap->tanggal_laporan }}</td>
                    <td>{{ $lap->tempat_pkl }}</td>
                    <td>{{ $lap->nama_instruktur }}</td>
                    <td>{{ $lap->nama_guru_pembimbing }}</td>
                    <td>{{ $lap->nama_proyek }}</td>
                    <td>{{ $lap->perencanaan }}</td>
                    <td>{{ $lap->pelaksanaan }}</td>
                    <td>{{ $lap->hasil }}</td>
                    <td>{{ $lap->catatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
