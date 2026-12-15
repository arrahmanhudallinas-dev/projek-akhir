<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Pembelajaran - CekDulu Admin</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 5%;
            background: white;
            border-bottom: 2px solid #111;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
        }

        .logo span {
            color: #75dca8;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link,
        .logout {
            display: inline-block;
            padding: 10px 15px;
            border: 2px solid #111;
            border-radius: 10px;
            color: #111;
            background: #83efbd;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1150px;
            margin: 38px auto 55px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin-bottom: 8px;
            font-size: clamp(24px, 4vw, 30px);
        }

        .page-heading p {
            color: #66716b;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            padding: 22px;
            border: 2px solid #111;
            border-radius: 17px;
            background: white;
            box-shadow: 4px 4px 0 #111;
        }

        .stat-card p {
            min-height: 38px;
            margin-bottom: 12px;
            color: #5f6963;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
        }

        .stat-value {
            color: #45b983;
            font-size: 32px;
            font-weight: 800;
        }

        .section {
            margin-top: 28px;
            padding: 25px;
            border: 2px solid #111;
            border-radius: 17px;
            background: white;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            margin-bottom: 6px;
            font-size: 21px;
        }

        .section-heading p {
            color: #66716b;
            font-size: 13px;
            line-height: 1.6;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e4eae6;
            text-align: left;
            vertical-align: middle;
            font-size: 13px;
        }

        th {
            color: #405047;
            background: #effaf3;
            font-size: 12px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fcf9;
        }

        .player-name {
            font-weight: 800;
        }

        .player-email {
            display: block;
            margin-top: 4px;
            color: #77827b;
            font-size: 11px;
        }

        .score {
            color: #269568;
            font-weight: 800;
        }

        .accuracy-cell {
            min-width: 115px;
        }

        .accuracy-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .accuracy-track {
            height: 7px;
            overflow: hidden;
            border-radius: 20px;
            background: #e8eee9;
        }

        .accuracy-fill {
            height: 100%;
            border-radius: inherit;
            background: #69cfa1;
        }

        .empty-state {
            padding: 35px 15px;
            color: #68756d;
            text-align: center;
            line-height: 1.7;
        }

        .footnote {
            margin-top: 14px;
            color: #77827b;
            font-size: 11px;
            line-height: 1.6;
        }

                .pdf-download-button {
            display: inline-block;
            margin: 15px 0 20px;
            padding: 12px 18px;
            border: 2px solid #17251e;
            border-radius: 11px;
            background: #69cfa1;
            color: #17251e;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
        }

        .pdf-download-button:hover {
            background: #48b985;
            transform: translateY(-2px);
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .navbar {
                padding: 15px 4%;
            }

            .logo {
                font-size: 19px;
            }

            .nav-link,
            .logout {
                padding: 9px 10px;
                font-size: 11px;
            }

            .container {
                width: 92%;
                margin-top: 27px;
            }

            .stats-grid {
                gap: 11px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card p {
                min-height: 34px;
                font-size: 11px;
            }

            .stat-value {
                font-size: 27px;
            }

            .section {
                padding: 17px 13px;
            }
        }

        @media (max-width: 350px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        .history-button {
            display: inline-block;
            padding: 9px 13px;
            border: 2px solid #111;
            border-radius: 9px;
            background: #83efbd;
            color: #111;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .history-button:hover {
            background: #55d99a;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

@php
    $totalAnswers = (int) $summary->total_correct + (int) $summary->total_wrong;
    $overallAccuracy = $totalAnswers > 0
        ? round(((int) $summary->total_correct / $totalAnswers) * 100, 1)
        : 0;
@endphp

<header class="navbar">
    <div class="logo">Cek<span>Dulu</span> Admin</div>

    <div class="nav-actions">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Keluar</button>
        </form>
    </div>
</header>

<main class="container">
    <section class="page-heading">
        <h1>Analisis Pembelajaran</h1>
        <a href="{{ route('admin.analytics.pdf') }}"
            class="pdf-download-button">
            Unduh Laporan PDF
        </a>
        <p>Pantau hasil pengerjaan kuis dan perkembangan belajar seluruh pemain CekDulu.</p>
    </section>

    <section class="stats-grid">
        <article class="stat-card">
            <p>Total Percobaan Kuis Selesai</p>
            <div class="stat-value">{{ number_format((int) $summary->total_attempts) }}</div>
        </article>

        <article class="stat-card">
            <p>Rata-rata Nilai</p>
            <div class="stat-value">{{ number_format((float) $summary->average_score, 1) }}</div>
        </article>

        <article class="stat-card">
            <p>Total Jawaban Benar</p>
            <div class="stat-value">{{ number_format((int) $summary->total_correct) }}</div>
        </article>

        <article class="stat-card">
            <p>Akurasi Keseluruhan</p>
            <div class="stat-value">{{ number_format($overallAccuracy, 1) }}%</div>
        </article>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Performa Pemain</h2>
                <p>Ringkasan nilai dan ketepatan jawaban setiap pemain dari seluruh kuis yang sudah selesai.</p>
            </div>
        </div>

        @if ($players->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pemain</th>
                            <th>Percobaan Selesai</th>
                            <th>Rata-rata Nilai</th>
                            <th>Akurasi</th>
                            <th>Jawaban Benar</th>
                            <th>Jawaban Salah</th>
                            <th>Riwayat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($players as $player)
                            @php
                                $playerTotalAnswers = (int) $player->total_correct + (int) $player->total_wrong;
                                $playerAccuracy = $playerTotalAnswers > 0
                                    ? round(((int) $player->total_correct / $playerTotalAnswers) * 100, 1)
                                    : 0;
                            @endphp
                            <tr>
                                <td>
                                    <span class="player-name">{{ $player->name }}</span>
                                    <span class="player-email">{{ $player->email }}</span>
                                </td>
                                <td>{{ (int) $player->total_attempts }}</td>
                                <td class="score">
                                    @if ((int) $player->total_attempts > 0)
                                        {{ number_format((float) $player->average_score, 1) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="accuracy-cell">
                                    <span class="accuracy-label">{{ number_format($playerAccuracy, 1) }}%</span>
                                    <div class="accuracy-track">
                                        <div class="accuracy-fill" style="width: {{ $playerAccuracy }}%;"></div>
                                    </div>
                                </td>
                                <td>{{ (int) $player->total_correct }}</td>
                                <td>{{ (int) $player->total_wrong }}</td>
                                <td>
                                    <a
                                        href="{{ route('admin.analytics.players.show', [
                                            'user' => $player->id
                                        ]) }}"
                                        class="history-button"
                                    >
                                        Lihat Riwayat →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h3>Belum ada data pemain</h3>
                <p>Data performa akan muncul setelah pemain menyelesaikan kuis.</p>
            </div>
        @endif

        <p class="footnote">
            Perhitungan hanya mencakup percobaan kuis dengan status selesai (completed).
            Akurasi dihitung dari jumlah jawaban benar dibandingkan seluruh jawaban yang tersimpan.
        </p>
    </section>
</main>

</body>
</html>
