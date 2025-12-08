<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penilaian Siswa - {{ $siswa->nama_lengkap }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2>Hasil Penilaian PKL</h2>
    <p><strong>Nama Siswa:</strong> {{ $siswa->nama_lengkap }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Pembimbing</th>
                <th>Nilai</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penilaian as $i => $nilai)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $nilai->pembimbing ?? '-' }}</td>
                    <td>{{ $nilai->nilai ?? '-' }}</td>
                    <td>{{ $nilai->catatan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
