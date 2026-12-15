
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Kuis CekDulu</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #17251e;
            font-size: 11px;
        }

        .header {
            padding-bottom: 15px;
            border-bottom: 3px solid #69cfa1;
        }

        .brand {
            color: #287b51;
            font-size: 27px;
            font-weight: bold;
        }

        .subtitle {
            margin-top: 5px;
            color: #607168;
            font-size: 11px;
        }

        .date {
            margin-top: 8px;
            color: #607168;
            font-size: 10px;
        }

        .section-title {
            margin: 22px 0 12px;
            font-size: 15px;
            font-weight: bold;
        }

        .identity-table,
        .statistics-table,
        .review-table {
            width: 100%;
            border-collapse: collapse;
        }

        .identity-table td {
            padding: 7px;
            border-bottom: 1px solid #dce9e1;
        }

        .identity-label {
            width: 35%;
            color: #607168;
        }

        .score-box {
            margin: 18px 0;
            padding: 20px;
            border: 1px solid #b8e8ce;
            border-radius: 8px;
            background: #eafaf1;
            text-align: center;
        }

        .score-number {
            color: #287b51;
            font-size: 38px;
            font-weight: bold;
        }

        .score-label {
            margin-top: 5px;
            color: #52645a;
            font-size: 11px;
        }

        .statistics-table {
            margin-top: 15px;
        }

        .statistics-table td {
            width: 33.33%;
            padding: 12px 8px;
            border: 1px solid #dce9e1;
            background: #f4fbf7;
            text-align: center;
        }

        .stat-number {
            color: #287b51;
            font-size: 21px;
            font-weight: bold;
        }

        .stat-label {
            margin-top: 5px;
            color: #607168;
            font-size: 10px;
        }

        .review-table {
            margin-top: 10px;
        }

        .review-table th {
            padding: 9px 7px;
            background: #287b51;
            color: white;
            text-align: left;
            font-size: 10px;
        }

        .review-table td {
            padding: 9px 7px;
            border-bottom: 1px solid #dce9e1;
            vertical-align: top;
            line-height: 1.6;
            font-size: 10px;
        }

        .status-correct {
            color: #287b51;
            font-weight: bold;
        }

        .status-wrong {
            color: #b94d42;
            font-weight: bold;
        }

        .explanation {
            margin-top: 5px;
            color: #52645a;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #dce9e1;
            color: #718078;
            font-size: 9px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="brand">CEKDULU</div>

        <div class="subtitle">
            Laporan Hasil Pembelajaran
        </div>

        <div class="date">
            Dicetak pada:
            {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <!-- IDENTITAS PEMAIN -->
    <div class="section-title">
        Informasi Pemain
    </div>

    <table class="identity-table">
        <tr>
            <td class="identity-label">Nama Pemain</td>
            <td><strong>{{ $userName }}</strong></td>
        </tr>

        <tr>
            <td class="identity-label">Kategori</td>
            <td>{{ $category->name }}</td>
        </tr>

        <tr>
            <td class="identity-label">Chapter</td>
            <td>{{ $attempt->chapter->name }}</td>
        </tr>

        <tr>
            <td class="identity-label">Tanggal Mulai</td>
            <td>
                {{ $attempt->started_at
                    ? \Carbon\Carbon::parse($attempt->started_at)->format('d-m-Y H:i')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <td class="identity-label">Tanggal Selesai</td>
            <td>
                {{ $attempt->completed_at
                    ? \Carbon\Carbon::parse($attempt->completed_at)->format('d-m-Y H:i')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <td class="identity-label">ID Percobaan</td>
            <td>{{ $attempt->id }}</td>
        </tr>
    </table>

    <!-- NILAI -->
    <div class="section-title">
        Ringkasan Hasil Kuis
    </div>

    <div class="score-box">
        <div class="score-number">{{ $score }}</div>
        <div class="score-label">NILAI AKHIR</div>
    </div>

    <table class="statistics-table">
        <tr>
            <td>
                <div class="stat-number">{{ $correctAnswers }}</div>
                <div class="stat-label">Jawaban Benar</div>
            </td>

            <td>
                <div class="stat-number"
                     style="color:#b94d42;">
                    {{ $wrongAnswers }}
                </div>
                <div class="stat-label">Jawaban Salah</div>
            </td>

            <td>
                <div class="stat-number">
                    {{ $totalQuestions }}
                </div>
                <div class="stat-label">Total Soal</div>
            </td>
        </tr>
    </table>

    <!-- PEMBAHASAN -->
    <div class="section-title">
        Detail Jawaban dan Pembahasan
    </div>

    <table class="review-table">
        <thead>
            <tr>
                <th width="7%">No.</th>
                <th width="39%">Pertanyaan</th>
                <th width="20%">Jawaban Pemain</th>
                <th width="20%">Jawaban Benar</th>
                <th width="14%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($answers as $index => $answer)

                @php
                    $options = $answer->question->options;

                    $correctOption = $options->firstWhere(
                        'is_correct',
                        true
                    );
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $answer->question->question_text }}
                    </td>

                    <td>
                        {{ $answer->selected_option_text ?? '-' }}
                    </td>

                    <td>
                        {{ $correctOption
                            ? ($correctOption->option_text
                                ?? $correctOption->option_key)
                            : '-' }}
                    </td>

                    <td>
                        @if ($answer->is_correct)
                            <span class="status-correct">
                                Benar
                            </span>
                        @else
                            <span class="status-wrong">
                                Salah
                            </span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td colspan="5">
                        <strong>Penjelasan:</strong>
                        <div class="explanation">
                            {{ $answer->question->explanation
                                ?? 'Tidak ada penjelasan.' }}
                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        Belum ada jawaban yang tersimpan.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem CekDulu.
        <br>
        Belajar Mengenali Media AI dan Media Asli.
    </div>

</body>
</html>
