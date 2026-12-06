<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Program Sekolah</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 4px; }
        p { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background: #e9eef8; }
    </style>
</head>
<body>
    <h1>Laporan Program Sekolah</h1>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>No.</th><th>Nama Program</th><th>Kategori</th><th>Jenjang</th><th>Durasi</th><th>Deskripsi</th></tr>
        </thead>
        <tbody>
            @forelse ($programs as $index => $program)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $program->nama_program }}</td>
                    <td>{{ $program->kategori }}</td>
                    <td>{{ $program->jenjang }}</td>
                    <td>{{ $program->durasi }}</td>
                    <td>{{ $program->deskripsi }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data program.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
