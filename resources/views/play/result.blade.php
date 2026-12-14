
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Kuis - CekDulu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #17251e;
        }

        .result-page {
            min-height: 100vh;
            padding: 30px 15px 50px;
            background: #83efbf;
        }

        .result-container {
            width: 100%;
            max-width: 900px;
            margin: auto;
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .back-button {
            padding: 10px 17px;
            border: 2px solid #17251e;
            border-radius: 11px;
            color: #17251e;
            background: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .category-label {
            padding: 9px 16px;
            border-radius: 30px;
            background: white;
            font-size: 12px;
            font-weight: 800;
        }

        .hero-result {
            padding: 32px 20px;
            border: 2px solid #17251e;
            border-radius: 24px;
            background: white;
            box-shadow: 6px 6px 0 rgba(23, 37, 30, .15);
            text-align: center;
        }

        .success-icon {
            display: flex;
            width: 75px;
            height: 75px;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #e2f9eb;
            font-size: 38px;
        }

        .hero-result h1 {
            margin: 0 0 8px;
            font-size: clamp(23px, 5vw, 32px);
        }

        .hero-result > p {
            margin: 0;
            color: #718078;
            font-size: 14px;
            line-height: 1.7;
        }

        .score-ring {
            display: flex;
            width: 170px;
            height: 170px;
            justify-content: center;
            align-items: center;
            margin: 25px auto 20px;
            border-radius: 50%;
            background: conic-gradient(
                #287b51 var(--score),
                #e3f1e8 var(--score)
            );
        }

        .score-inner {
            display: flex;
            width: 138px;
            height: 138px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: white;
        }

        .score-number {
            font-size: 43px;
            font-weight: 900;
            line-height: 1.1;
            color: #287b51;
        }

        .score-label {
            margin-top: 5px;
            color: #718078;
            font-size: 12px;
            font-weight: 700;
        }

        .result-message {
            display: inline-block;
            margin-top: 5px;
            padding: 10px 20px;
            border-radius: 30px;
            background: #e5f8ed;
            color: #287b51;
            font-size: 14px;
            font-weight: 800;
        }

        .chapter-information {
            margin-top: 15px;
            color: #718078;
            font-size: 13px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-top: 22px;
        }

        .stat-card {
            padding: 20px 12px;
            border: 2px solid #17251e;
            border-radius: 17px;
            background: white;
            text-align: center;
            box-shadow: 3px 3px 0 rgba(23, 37, 30, .12);
        }

        .stat-icon {
            margin-bottom: 7px;
            font-size: 25px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 900;
        }

        .stat-title {
            color: #718078;
            font-size: 12px;
            font-weight: 700;
        }

        .correct-stat .stat-number {
            color: #287b51;
        }

        .wrong-stat .stat-number {
            color: #c45a4d;
        }

        .total-stat .stat-number {
            color: #316b98;
        }

        .review-section {
            margin-top: 28px;
        }

        .section-heading {
            margin-bottom: 15px;
        }

        .section-heading h2 {
            margin: 0 0 5px;
            font-size: 21px;
        }

        .section-heading p {
            margin: 0;
            color: #52645a;
            font-size: 13px;
        }

        .review-card {
            margin-bottom: 15px;
            padding: 21px;
            border: 2px solid #17251e;
            border-radius: 17px;
            background: white;
            box-shadow: 3px 3px 0 rgba(23, 37, 30, .10);
        }

        .review-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .question-label {
            color: #718078;
            font-size: 12px;
            font-weight: 800;
        }

        .answer-status {
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
        }

        .answer-status.correct {
            background: #e2f9eb;
            color: #287b51;
        }

        .answer-status.wrong {
            background: #fff0ed;
            color: #b45345;
        }

        .review-question {
            margin: 0 0 15px;
            font-size: 16px;
            line-height: 1.6;
        }

        .answer-detail {
            display: grid;
            gap: 9px;
        }

        .answer-box {
            padding: 12px 14px;
            border-radius: 11px;
            background: #f1f7f3;
        }

        .answer-box.correct-answer {
            background: #e6f8ed;
        }

        .answer-box.wrong-answer {
            background: #fff2ef;
        }

        .answer-box small {
            display: block;
            margin-bottom: 4px;
            color: #718078;
            font-size: 11px;
            font-weight: 800;
        }

        .answer-box strong {
            display: block;
            font-size: 13px;
            line-height: 1.6;
        }

        .explanation {
            margin-top: 13px;
            padding: 14px;
            border-left: 4px solid #55b985;
            border-radius: 8px;
            background: #f7fbf8;
        }

        .explanation strong {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .explanation p {
            margin: 0;
            color: #52645a;
            font-size: 13px;
            line-height: 1.7;
        }

        .result-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 25px;
        }

        .action-button {
            display: block;
            padding: 15px 12px;
            border: 2px solid #17251e;
            border-radius: 12px;
            background: #69cfa1;
            color: #17251e;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            text-decoration: none;
            transition: .2s;
        }

        .action-button.secondary {
            background: white;
        }

        .action-button:hover {
            transform: translateY(-2px);
        }

        .result-footer {
            margin-top: 25px;
            color: #52645a;
            font-size: 12px;
            text-align: center;
            line-height: 1.7;
        }

        @media (max-width: 560px) {
            .result-page {
                padding: 20px 12px 35px;
            }

            .hero-result {
                padding: 25px 13px;
            }

            .statistics {
                gap: 8px;
            }

            .stat-card {
                padding: 15px 5px;
            }

            .stat-number {
                font-size: 23px;
            }

            .stat-title {
                font-size: 10px;
            }

            .review-card {
                padding: 15px 12px;
            }

            .review-top {
                align-items: flex-start;
            }

            .result-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@php
    $score = max(0, min(100, $score));

    if ($score >= 80) {
        $message = 'Luar biasa! Kamu sudah memahami materi dengan baik!';
        $icon = '🏆';
    } elseif ($score >= 60) {
        $message = 'Bagus! Terus tingkatkan kemampuan mengenal media AI!';
        $icon = '🌟';
    } else {
        $message = 'Jangan menyerah! Yuk, pelajari kembali petunjuknya!';
        $icon = '📚';
    }
@endphp

<div class="result-page">
    <main class="result-container">

        <header class="result-header">
            <a href="{{ route('play.chapters', [
                'category' => $category->slug
            ]) }}" class="back-button">
                ← Kembali
            </a>

            <span class="category-label">
                {{ $category->name }}
            </span>
        </header>

        <!-- Ringkasan hasil -->
        <section class="hero-result">

            <div class="success-icon">
                {{ $icon }}
            </div>

            <h1>Yey, Kuis Selesai!</h1>

            <p>
                Kamu telah menyelesaikan kuis
                <strong>{{ $attempt->chapter->name }}</strong>.
                Berikut hasil pembelajaranmu.
            </p>

            <div class="score-ring"
                 style="--score: {{ $score }}%;">
                <div class="score-inner">
                    <span class="score-number">{{ $score }}</span>
                    <span class="score-label">NILAI AKHIR</span>
                </div>
            </div>

            <div class="result-message">
                {{ $message }}
            </div>

            <div class="chapter-information">
                {{ $category->name }} ·
                {{ $attempt->chapter->name }}
            </div>

        </section>

        <!-- Statistik jawaban -->
        <section class="statistics">

            <div class="stat-card correct-stat">
                <div class="stat-icon">✅</div>
                <div class="stat-number">{{ $correctAnswers }}</div>
                <div class="stat-title">Jawaban Benar</div>
            </div>

            <div class="stat-card wrong-stat">
                <div class="stat-icon">❌</div>
                <div class="stat-number">{{ $wrongAnswers }}</div>
                <div class="stat-title">Jawaban Salah</div>
            </div>

            <div class="stat-card total-stat">
                <div class="stat-icon">📝</div>
                <div class="stat-number">{{ $totalQuestions }}</div>
                <div class="stat-title">Total Soal</div>
            </div>

        </section>

        <!-- Pembahasan jawaban -->
        <section class="review-section">

            <div class="section-heading">
                <h2>📖 Yuk, Pelajari Kembali!</h2>
                <p>
                    Lihat jawabanmu dan pahami penjelasan
                    dari setiap pertanyaan.
                </p>
            </div>

            @foreach ($answers as $index => $answer)

                @php
                    $options = $answer->question->options;

                    $selectedOption = $options->firstWhere(
                        'id',
                        $answer->selected_option_id
                    );

                    $correctOption = $options->firstWhere(
                        'is_correct',
                        true
                    );
                @endphp

                <article class="review-card">

                    <div class="review-top">
                        <span class="question-label">
                            PERTANYAAN {{ $index + 1 }}
                        </span>

                        @if ($answer->is_correct)
                            <span class="answer-status correct">
                                ✓ Benar
                            </span>
                        @else
                            <span class="answer-status wrong">
                                ✕ Belum Tepat
                            </span>
                        @endif
                    </div>

                    <h3 class="review-question">
                        {{ $answer->question->question_text }}
                    </h3>

                    <div class="answer-detail">

                        <div class="answer-box
                            {{ $answer->is_correct
                                ? 'correct-answer'
                                : 'wrong-answer' }}">

                            <small>JAWABAN KAMU</small>

                            <strong>
                                {{ $answer->selected_option_text
                                    ?? 'Tidak ada jawaban' }}
                            </strong>

                        </div>

                        @if (!$answer->is_correct && $correctOption)

                            <div class="answer-box correct-answer">
                                <small>JAWABAN YANG TEPAT</small>

                                <strong>
                                    {{ $correctOption->option_text
                                        ?? $correctOption->option_key }}
                                </strong>
                            </div>

                        @endif

                    </div>

                    <div class="explanation">
                        <strong>💡 Penjelasan Pembelajaran</strong>

                        <p>
                            {{ $answer->question->explanation
                                ?? 'Terus perhatikan detail gambar dan pelajari kembali materi pada chapter ini.' }}
                        </p>
                    </div>

                </article>

            @endforeach

        </section>

        <!-- Tombol navigasi -->
        <div class="result-actions">

            <a href="{{ route('play.instructions', [
                'category' => $category->slug,
                'chapter' => $attempt->chapter->id
            ]) }}" class="action-button">
                🔄 Ulangi Kuis
            </a>

            <a href="{{ route('play.chapters', [
                'category' => $category->slug
            ]) }}" class="action-button secondary">
                📚 Kembali ke Daftar Chapter
            </a>

        </div>

        <footer class="result-footer">
            <strong>CekDulu – Belajar Mengenali Media AI</strong>
            <br>
            Terus belajar, amati detailnya, dan jangan mudah tertipu media digital!
        </footer>

    </main>
</div>

</body>
</html>
