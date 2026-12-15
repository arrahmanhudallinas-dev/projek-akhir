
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

        /* ==========================================
           1. BACKGROUND HALAMAN
        ========================================== */

        .result-page {
            min-height: 100vh;
            padding: 30px 18px 50px;

            background-color: #83efbf;
            background-image: url('{{ asset('images/latar-hijau.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .result-container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }

        /* ==========================================
           2. HEADER DAN TOMBOL KEMBALI
        ========================================== */

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 12px;
            margin-bottom: 25px;
        }

        /* Tombol kembali mengikuti desain halaman lain */
        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 23px;

            border: 2px solid #17251e;
            border-radius: 12px;

            color: #17251e;
            background: #ffffff;

            text-decoration: none;
            font-size: 14px;
            font-weight: 800;

            box-shadow: 3px 3px 0 #17251e;
            transition: .2s ease;
        }

        .back-button:hover {
            background: #83efbf;
            transform: translateY(-2px);
        }

        .back-button:active {
            background: #69cfa1;
            transform: translateY(1px);
            box-shadow: none;
        }

        .category-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 17px;

            border-radius: 30px;
            background: #ffffff;

            color: #17251e;
            font-size: 14px;
            font-weight: 800;
        }

        /* ==========================================
           3. KARTU UTAMA HASIL KUIS
        ========================================== */

        .hero-result {
            padding: 32px 24px;

            border: 2px solid #17251e;
            border-radius: 24px;

            background: #ffffff;
            box-shadow: 6px 6px 0 rgba(23, 37, 30, .15);

            text-align: center;
        }

        /* Ikon mengikuti gambar chapter */
        .result-chapter-icon {
            display: flex;

            width: 92px;
            height: 76px;

            margin: 0 auto 18px;

            align-items: center;
            justify-content: center;

            overflow: hidden;

            border: 1.5px solid #222222;
            border-radius: 13px;

            background: #e9fbf1;
        }

        .result-chapter-icon img {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: cover;
            object-position: center;

            border-radius: 11px;
        }

        .result-icon-fallback {
            font-size: 38px;
        }

        .hero-result h1 {
            margin: 0 0 10px;

            color: #17251e;
            font-size: clamp(25px, 4vw, 33px);
            font-weight: 900;
            line-height: 1.3;
        }

        .hero-result > p {
            max-width: 650px;
            margin: 0 auto;

            color: #46594d;
            font-size: 15px;
            line-height: 1.8;
        }

        /* ==========================================
           4. LINGKARAN NILAI AKHIR
        ========================================== */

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
            background: #ffffff;
        }

        .score-number {
            color: #287b51;
            font-size: 45px;
            font-weight: 900;
            line-height: 1.1;
        }

        .score-label {
            margin-top: 6px;

            color: #46594d;
            font-size: 13px;
            font-weight: 800;
        }

        /* Pesan berdasarkan nilai */
        .result-message {
            display: inline-block;

            max-width: 100%;
            margin-top: 5px;
            padding: 12px 20px;

            border-radius: 30px;
            background: #e5f8ed;

            color: #246b48;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.6;
        }

        .chapter-information {
            margin-top: 15px;

            color: #46594d;
            font-size: 14px;
            font-weight: 600;
        }

        /* ==========================================
           5. STATISTIK JAWABAN
        ========================================== */

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));

            gap: 15px;
            margin-top: 22px;
        }

        .stat-card {
            padding: 22px 12px;

            border: 2px solid #17251e;
            border-radius: 17px;

            background: #ffffff;
            text-align: center;

            box-shadow: 3px 3px 0 rgba(23, 37, 30, .12);
        }

        .stat-icon {
            margin-bottom: 8px;
            font-size: 29px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 900;
            line-height: 1.2;
        }

        .stat-title {
            margin-top: 5px;

            color: #46594d;
            font-size: 13px;
            font-weight: 700;
        }

        .correct-stat .stat-number {
            color: #287b51;
        }

        .wrong-stat .stat-number {
            color: #b94d42;
        }

        .total-stat .stat-number {
            color: #316b98;
        }

        /* ==========================================
           6. BAGIAN PEMBAHASAN
        ========================================== */

        .review-section {
            margin-top: 30px;
        }

        .section-heading {
            margin-bottom: 17px;
        }

        .section-heading h2 {
            margin: 0 0 7px;

            color: #17251e;
            font-size: 23px;
            font-weight: 900;
        }

        .section-heading p {
            margin: 0;

            color: #354d3e;
            font-size: 15px;
            line-height: 1.7;
        }

        /* Kartu setiap pertanyaan */
        .review-card {
            margin-bottom: 16px;
            padding: 22px;

            border: 2px solid #17251e;
            border-radius: 17px;

            background: #ffffff;
            box-shadow: 3px 3px 0 rgba(23, 37, 30, .10);
        }

        .review-top {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 10px;
            margin-bottom: 14px;
        }

        .question-label {
            color: #46594d;
            font-size: 13px;
            font-weight: 800;
        }

        .answer-status {
            display: inline-flex;
            align-items: center;

            padding: 8px 13px;

            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
        }

        .answer-status.correct {
            background: #e2f9eb;
            color: #246b48;
        }

        .answer-status.wrong {
            background: #fff0ed;
            color: #a94338;
        }

        /* Teks pertanyaan */
        .review-question {
            margin: 0 0 17px;

            color: #17251e;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.6;
        }

        /* ==========================================
           7. JAWABAN PENGGUNA DAN JAWABAN TEPAT
        ========================================== */

        .answer-detail {
            display: grid;
            gap: 10px;
        }

        .answer-box {
            padding: 15px;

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
            margin-bottom: 6px;

            color: #46594d;
            font-size: 12px;
            font-weight: 800;
        }

        .answer-box strong {
            display: block;

            color: #17251e;
            font-size: 15px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* ==========================================
           8. PENJELASAN PEMBELAJARAN
        ========================================== */

        .explanation {
            margin-top: 14px;
            padding: 16px;

            border-left: 5px solid #48b985;
            border-radius: 9px;

            background: #f5fbf7;
        }

        .explanation strong {
            display: block;
            margin-bottom: 7px;

            color: #246b48;
            font-size: 14px;
        }

        .explanation p {
            margin: 0;

            color: #354d3e;
            font-size: 14px;
            line-height: 1.8;
        }

        /* ==========================================
           9. TOMBOL NAVIGASI
        ========================================== */

        .result-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 12px;
            margin-top: 25px;
        }

        .action-button {
            display: flex;
            align-items: center;
            justify-content: center;

            min-height: 52px;
            padding: 14px 12px;

            border: 2px solid #17251e;
            border-radius: 12px;

            background: #69cfa1;
            color: #17251e;

            font-family: inherit;
            font-size: 14px;
            font-weight: 800;

            text-align: center;
            text-decoration: none;

            box-shadow: 3px 3px 0 #17251e;
            transition: .2s ease;
        }

        .action-button.secondary {
            background: #ffffff;
        }
        .action-button.pdf-download {
            grid-column: 1 / -1;
            background: #e5f8ed;
            color: #246b48;
        }

        .action-button.pdf-download:hover {
            background: #83efbf;
        }

        .action-button:hover {
            background: #83efbf;
            transform: translateY(-2px);
        }

        .action-button:active {
            transform: translateY(1px);
            box-shadow: none;
        }

        /* ==========================================
           10. FOOTER HALAMAN HASIL
        ========================================== */

        .result-footer {
            margin-top: 27px;

            color: #354d3e;
            font-size: 14px;
            line-height: 1.8;
            text-align: center;
        }

        .result-footer strong {
            color: #17251e;
        }

        /* ==========================================
           11. RESPONSIVE TABLET
        ========================================== */

        @media (max-width: 750px) {
            .result-container {
                max-width: 680px;
            }

            .hero-result {
                padding: 28px 18px;
            }

            .review-card {
                padding: 19px;
            }
        }

        /* ==========================================
           12. RESPONSIVE HP
        ========================================== */

        @media (max-width: 560px) {
            .result-page {
                padding: 20px 12px 35px;
                background-attachment: scroll;
            }

            .result-header {
                margin-bottom: 20px;
            }

            .back-button {
                padding: 9px 16px;
                font-size: 12px;
            }

            .category-label {
                padding: 9px 13px;
                font-size: 12px;
            }

            .hero-result {
                padding: 25px 14px;
                border-radius: 18px;
            }

            .result-chapter-icon {
                width: 82px;
                height: 68px;
                margin-bottom: 15px;
            }

            .hero-result h1 {
                font-size: 25px;
            }

            .hero-result > p {
                font-size: 13px;
            }

            .score-ring {
                width: 145px;
                height: 145px;
                margin: 22px auto 17px;
            }

            .score-inner {
                width: 117px;
                height: 117px;
            }

            .score-number {
                font-size: 38px;
            }

            .result-message {
                padding: 10px 13px;
                font-size: 12px;
            }

            .chapter-information {
                font-size: 12px;
            }

            .statistics {
                gap: 8px;
                margin-top: 17px;
            }

            .stat-card {
                padding: 15px 5px;
                border-radius: 13px;
            }

            .stat-icon {
                font-size: 23px;
            }

            .stat-number {
                font-size: 24px;
            }

            .stat-title {
                font-size: 10px;
            }

            .review-section {
                margin-top: 25px;
            }

            .section-heading h2 {
                font-size: 20px;
            }

            .section-heading p {
                font-size: 13px;
            }

            .review-card {
                padding: 16px 13px;
                border-radius: 14px;
            }

            .review-top {
                align-items: flex-start;
            }

            .question-label {
                font-size: 11px;
            }

            .answer-status {
                padding: 7px 10px;
                font-size: 11px;
            }

            .review-question {
                font-size: 16px;
            }

            .answer-box {
                padding: 12px;
            }

            .answer-box small {
                font-size: 11px;
            }

            .answer-box strong {
                font-size: 13px;
            }

            .explanation {
                padding: 13px;
            }

            .explanation strong {
                font-size: 13px;
            }

            .explanation p {
                font-size: 13px;
            }

            .result-actions {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .action-button {
                min-height: 48px;
                padding: 13px;
                font-size: 13px;
            }

            .result-footer {
                font-size: 12px;
            }
        }

        /* HP sangat kecil */
        @media (max-width: 350px) {
            .statistics {
                grid-template-columns: 1fr;
            }

            .stat-card {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 12px;
            }

            .stat-icon {
                margin: 0;
            }
        }
    </style>
</head>

<body>

@php
    // Mengambil data chapter yang sedang dikerjakan
    $chapter = $attempt->chapter;

    // Daftar ikon gambar berdasarkan kategori dan chapter
    $chapterImages = [

        // Kategori Gambar
        'gambar' => [
            'hewan' => 'images/tingkatan/iconCat.png',
            'manusia' => 'images/tingkatan/kakakaaa.png',
            'alam' => 'images/tingkatan/alam.png',
            'makanan-dan-benda' => 'images/tingkatan/pakan.png',
            'bangunan-dan-tempat' => 'images/tingkatan/bangunan.png',
        ],

        // Kategori Video
        'video' => [
            'hewan' => 'images/tingkatan/video-hewan.png',
            'manusia' => 'images/tingkatan/video-manusia.png',
            'alam' => 'images/tingkatan/video-alam.png',
            'transportasi' => 'images/tingkatan/video-transportasi.png',
            'aktivitas-sehari-hari' => 'images/tingkatan/video-aktivitas.png',
        ],

        // Kategori Suara
        'suara' => [
            'suara-hewan' => 'images/tingkatan/suara-hewan.png',
            'suara-manusia' => 'images/tingkatan/suara-manusia.png',
            'musik-dan-instrumen' => 'images/tingkatan/suara-musik.png',
            'suara-alam' => 'images/tingkatan/suara-alam.png',
            'suara-buatan-ai' => 'images/tingkatan/suara-ai.png',
        ],

    ];

    // Ikon cadangan apabila gambar belum tersedia
    $chapterIcons = [
        'hewan' => '🐾',
        'manusia' => '👥',
        'alam' => '🌿',
        'makanan-dan-benda' => '🍎',
        'bangunan-dan-tempat' => '🏙️',
        'transportasi' => '🚗',
        'aktivitas-sehari-hari' => '🏡',
        'suara-hewan' => '🐦',
        'suara-manusia' => '🗣️',
        'musik-dan-instrumen' => '🎵',
        'suara-alam' => '🌧️',
        'suara-buatan-ai' => '🔊',
    ];

    // Mengambil gambar sesuai kategori dan chapter
    $resultIconPath =
        $chapterImages[$category->slug][$chapter->slug] ?? null;

    // Memeriksa apakah gambar tersedia
    $resultIconExists = $resultIconPath &&
        file_exists(public_path($resultIconPath));

    // Mengambil ikon cadangan
    $resultIconFallback = $chapterIcons[$chapter->slug] ?? '📚';

    // Memastikan nilai berada pada rentang 0 sampai 100
    $score = max(0, min(100, (int) $score));

    // Menentukan pesan berdasarkan nilai kuis
    if ($score >= 80) {
        $message = 'Hebat! Kamu sudah memahami materi dengan sangat baik!';
    } elseif ($score >= 60) {
        $message = 'Bagus! Terus berlatih agar semakin teliti mengenali media AI.';
    } else {
        $message = 'Tidak apa-apa. Yuk, pelajari kembali pembahasannya agar semakin paham!';
    }
@endphp

<!-- ==========================================
     HALAMAN HASIL KUIS
========================================== -->

<div class="result-page">

    <main class="result-container">

        <!-- HEADER DAN TOMBOL KEMBALI -->
        <header class="result-header">

            <a
                href="{{ route('play.chapters', [
                    'category' => $category->slug
                ]) }}"
                class="back-button"
            >
                Kembali
            </a>

            <span class="category-label">
                {{ $category->name }}
            </span>

        </header>

        <!-- ======================================
             RINGKASAN HASIL KUIS
        ======================================= -->

        <section class="hero-result">

            <!-- Ikon mengikuti chapter yang dikerjakan -->
            <div class="result-chapter-icon">

                @if ($resultIconExists)

                    <img
                        src="{{ asset($resultIconPath) }}"
                        alt="Gambar {{ $chapter->name }}"
                    >

                @else

                    <span class="result-icon-fallback">
                        {{ $resultIconFallback }}
                    </span>

                @endif

            </div>

            <h1>Yey, Kuis Selesai!</h1>

            <p>
                Kamu telah menyelesaikan kuis
                <strong>{{ $chapter->name }}</strong>.
                Berikut hasil pembelajaranmu.
            </p>

            <!-- NILAI AKHIR -->
            <div
                class="score-ring"
                style="--score: {{ $score }}%;"
            >

                <div class="score-inner">

                    <span class="score-number">
                        {{ $score }}
                    </span>

                    <span class="score-label">
                        NILAI AKHIR
                    </span>

                </div>

            </div>

            <!-- PESAN PENYEMANGAT -->
            <div class="result-message">
                {{ $message }}
            </div>

            <div class="chapter-information">
                {{ $category->name }} · {{ $chapter->name }}
            </div>

        </section>

        <!-- ======================================
             STATISTIK JAWABAN
        ======================================= -->

        <section class="statistics">

            <!-- Jawaban benar -->
            <div class="stat-card correct-stat">

                <div class="stat-icon">✅</div>

                <div class="stat-number">
                    {{ $correctAnswers }}
                </div>

                <div class="stat-title">
                    Jawaban Benar
                </div>

            </div>

            <!-- Jawaban salah -->
            <div class="stat-card wrong-stat">

                <div class="stat-icon">❌</div>

                <div class="stat-number">
                    {{ $wrongAnswers }}
                </div>

                <div class="stat-title">
                    Jawaban Salah
                </div>

            </div>

            <!-- Total soal -->
            <div class="stat-card total-stat">

                <div class="stat-icon">📝</div>

                <div class="stat-number">
                    {{ $totalQuestions }}
                </div>

                <div class="stat-title">
                    Total Soal
                </div>

            </div>

        </section>

        <!-- ======================================
             PEMBAHASAN JAWABAN
        ======================================= -->

        <section class="review-section">

            <div class="section-heading">

                <h2>Yuk, Pelajari Kembali!</h2>

                <p>
                    Perhatikan jawabanmu dan pahami penjelasan
                    dari setiap pertanyaan. Dengan begitu,
                    kamu bisa semakin teliti mengenali media AI.
                </p>

            </div>

            @foreach ($answers as $index => $answer)

                @php

                    // Mengambil semua pilihan jawaban
                    $options = $answer->question->options;

                    // Mengambil jawaban yang dipilih pengguna
                    $selectedOption = $options->firstWhere(
                        'id',
                        $answer->selected_option_id
                    );

                    // Mengambil jawaban yang benar
                    $correctOption = $options->firstWhere(
                        'is_correct',
                        true
                    );

                @endphp

                <!-- KARTU PEMBAHASAN SETIAP SOAL -->
                <article class="review-card">

                    <div class="review-top">

                        <span class="question-label">
                            PERTANYAAN {{ $index + 1 }}
                        </span>

                        @if ($answer->is_correct)

                            <span class="answer-status correct">
                                Benar
                            </span>

                        @else

                            <span class="answer-status wrong">
                                Belum Tepat
                            </span>

                        @endif

                    </div>

                    <!-- Pertanyaan -->
                    <h3 class="review-question">
                        {{ $answer->question->question_text }}
                    </h3>

                    <!-- Detail jawaban -->
                    <div class="answer-detail">

                        <div class="answer-box
                            {{ $answer->is_correct
                                ? 'correct-answer'
                                : 'wrong-answer' }}">

                            <small>
                                JAWABAN KAMU
                            </small>

                            <strong>
                                {{ $answer->selected_option_text
                                    ?? 'Tidak ada jawaban' }}
                            </strong>

                        </div>

                        @if (!$answer->is_correct && $correctOption)

                            <div class="answer-box correct-answer">

                                <small>
                                    JAWABAN YANG TEPAT
                                </small>

                                <strong>
                                    {{ $correctOption->option_text
                                        ?? $correctOption->option_key }}
                                </strong>

                            </div>

                        @endif

                    </div>

                    <!-- Penjelasan pembelajaran -->
                    <div class="explanation">

                        <strong>
                            Penjelasan Pembelajaran
                        </strong>

                        <p>
                            {{ $answer->question->explanation
                                ?? 'Terus perhatikan detail gambar dan pelajari kembali materi pada chapter ini.' }}
                        </p>

                    </div>

                </article>

            @endforeach

        </section>

        <!-- ======================================
             TOMBOL NAVIGASI HASIL KUIS
        ======================================= -->

                
        <div class="result-actions">

            <a
                href="{{ route('play.instructions', [
                    'category' => $category->slug,
                    'chapter' => $chapter->id
                ]) }}"
                class="action-button"
            >
                Ulangi Kuis
            </a>

            <a
                href="{{ route('play.chapters', [
                    'category' => $category->slug
                ]) }}"
                class="action-button secondary"
            >
                Kembali ke Tingkatan
            </a>

            <a
                href="{{ route('play.result.pdf', [
                    'category' => $category->slug,
                    'attempt' => $attempt->id
                ]) }}"
                class="action-button pdf-download"
            >
                Unduh Hasil PDF
            </a>

        </div>


        <!-- FOOTER -->
        <footer class="result-footer">

            <strong>
                CekDulu – Belajar Mengenali Media AI
            </strong>

            <br>

            Terus belajar, amati detailnya, dan jangan mudah tertipu media digital!

        </footer>

    </main>

</div>

</body>
</html>
