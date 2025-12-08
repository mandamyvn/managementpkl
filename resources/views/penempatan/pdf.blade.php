<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Penempatan PKL</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2 align="center">Data Penempatan PKL</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Siswa</th>
                <th>Tempat PKL</th>
                <th>Guru Pembimbing</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penempatan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                   <td>{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->tempat_pkl?->nama }}</td>
                    <td>{{ $item->guru?->name }}</td>
                    <td>{{ $item->tgl_mulai }}</td>
                    <td>{{ $item->tgl_selesai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
