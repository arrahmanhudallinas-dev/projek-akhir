<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pemain - CekDulu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f6;
            color: #222;
        }

        .navbar {
            background: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #111;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #45b983;
        }

        .back-button {
            padding: 10px 16px;
            border: 2px solid #111;
            border-radius: 9px;
            color: #111;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #68736d;
            line-height: 1.6;
        }

        .player-card {
            padding: 23px;
            background: white;
            border: 2px solid #111;
            border-radius: 16px;
            box-shadow: 4px 4px 0 #111;
            margin-bottom: 25px;
        }

        .player-card h2 {
            margin-bottom: 8px;
        }

        .player-card p {
            color: #68736d;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 28px;
        }

        .stat-card {
            padding: 20px;
            background: white;
            border: 2px solid #111;
            border-radius: 15px;
            box-shadow: 3px 3px 0 #111;
        }

        .stat-card span {
            display: block;
            margin-bottom: 10px;
            color: #68736d;
            font-size: 12px;
        }

        .stat-card strong {
            font-size: 28px;
            color: #45b983;
        }

        .history-section {
            padding: 25px;
            background: white;
            border: 2px solid #111;
            border-radius: 17px;
        }

        .history-section h2 {
            margin-bottom: 8px;
        }

        .section-description {
            margin-bottom: 20px;
            color: #68736d;
            font-size: 13px;
            line-height: 1.6;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e4eae6;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #e8f9ef;
            color: #245b40;
        }

        .score {
            font-weight: bold;
            color: #287b51;
        }

        .correct {
            color: #287b51;
            font-weight: bold;
        }

        .wrong {
            color: #c45a4d;
            font-weight: bold;
        }

        .empty {
            padding: 35px 15px;
            color: #68736d;
            text-align: center;
            line-height: 1.7;
        }

        .footer {
            margin-top: 25px;
            color: #68736d;
            font-size: 12px;
            text-align: center;
        }

        @media(max-width: 800px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 500px) {
            .container {
                width: 92%;
                margin-top: 25px;
            }

            .heading h1 {
                font-size: 23px;
            }

            .stats {
                gap: 11px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card strong {
                font-size: 24px;
            }

            .history-section {
                padding: 17px 12px;
            }
        }
            .detail-button {
            display: inline-block;
            padding: 9px 13px;
            border: 1.5px solid #17251e;
            border-radius: 8px;
            background: #83efbd;
            color: #17251e;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .detail-button:hover {
            background: #55d99a;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">
        Cek<span>Dulu</span> Admin
    </div>

    <a href="{{ route('admin.analytics') }}" class="back-button">
        ← Kembali
    </a>
</header>

<main class="container">

    <section class="heading">
        <h1>Perkembangan Pemain</h1>
        <p>Riwayat dan perkembangan pembelajaran pemain CekDulu.</p>
    </section>

    <section class="player-card">
        <h2>{{ $user->name }}</h2>
        <p>{{ $user->email }}</p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <span>Total Percobaan</span>
            <strong>{{ $summary->total_attempts }}</strong>
        </div>

        <div class="stat-card">
            <span>Rata-rata Nilai</span>
            <strong>{{ number_format((float) $summary->average_score, 1) }}</strong>
        </div>

        <div class="stat-card">
            <span>Total Jawaban Benar</span>
            <strong>{{ $summary->total_correct }}</strong>
        </div>

        <div class="stat-card">
            <span>Total Jawaban Salah</span>
            <strong>{{ $summary->total_wrong }}</strong>
        </div>

    </section>

    <section class="history-section">

        <h2>Riwayat Bermain</h2>

        <p class="section-description">
            Daftar chapter yang telah diselesaikan pemain.
        </p>

        @if ($attempts->isNotEmpty())

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kategori</th>
                            <th>Chapter</th>
                            <th>Tanggal Selesai</th>
                            <th>Nilai</th>
                            <th>Benar</th>
                            <th>Salah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($attempts as $index => $attempt)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $attempt->category_name }}</td>

                                <td>
                                    {{ $attempt->chapter_name }}
                                </td>

                                <td>
                                    {{ $attempt->completed_at
                                        ? \Carbon\Carbon::parse($attempt->completed_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="score">
                                    {{ $attempt->score ?? 0 }}
                                </td>

                                <td class="correct">
                                    {{ $attempt->correct_answers }}
                                </td>

                                <td class="wrong">
                                    {{ $attempt->wrong_answers }}
                                </td>
                                
                                <td>
                                    <a
                                        href="{{ route('admin.analytics.attempts.show', [
                                            'attempt' => $attempt->id
                                        ]) }}"
                                        class="detail-button"
                                    >
                                        Lihat Detail →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="empty">
                <h3>Belum Ada Riwayat Bermain</h3>
                <p>
                    Pemain ini belum menyelesaikan percobaan kuis.
                </p>
            </div>

        @endif

    </section>

    <div class="footer">
        CekDulu — Analisis Perkembangan Pembelajaran
    </div>

</main>

</body>
</html>
