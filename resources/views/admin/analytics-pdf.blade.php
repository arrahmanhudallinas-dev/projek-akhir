
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis CekDulu</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #17251e;
            font-size: 12px;
        }

        h1 {
            color: #287b51;
            border-bottom: 3px solid #69cfa1;
            padding-bottom: 12px;
        }

        .summary {
            background: #eafaf1;
            padding: 15px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #287b51;
            color: white;
        }

        th, td {
            padding: 9px;
            border: 1px solid #dce9e1;
            text-align: left;
        }
    </style>
</head>
<body>

    <h1>CEKDULU</h1>
    <p>Laporan Analisis Pembelajaran</p>

    <div class="summary">
        <strong>Ringkasan Pembelajaran</strong>
        <p>Total Percobaan: {{ $summary->total_attempts }}</p>
        <p>Rata-rata Nilai:
            {{ number_format((float) $summary->average_score, 1) }}
        </p>
        <p>Jawaban Benar: {{ $summary->total_correct }}</p>
        <p>Jawaban Salah: {{ $summary->total_wrong }}</p>
    </div>

    <h3>Performa Pemain</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Percobaan</th>
                <th>Rata-rata Nilai</th>
                <th>Benar</th>
                <th>Salah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($players as $player)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $player->name }}</td>
                    <td>{{ $player->email }}</td>
                    <td>{{ $player->total_attempts }}</td>
                    <td>{{ $player->average_score }}</td>
                    <td>{{ $player->total_correct }}</td>
                    <td>{{ $player->total_wrong }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data pemain.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 25px; text-align: center;">
        Laporan dibuat otomatis oleh sistem CekDulu.
    </p>

</body>
</html>
