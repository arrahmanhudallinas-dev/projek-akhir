
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kuis CekDulu</title>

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

        .quiz-page {
            min-height: 100vh;
            padding: 25px 18px 45px;

            background-color: #83efbf;
            background-image: url('{{ asset('images/latar-hijau.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .quiz-container {
            width: 100%;
            max-width: 950px;
            margin: 0 auto;
        }

        /* ==========================================
           2. HEADER DAN TOMBOL KEMBALI
        ========================================== */

        .quiz-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 23px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 23px;

            border: 2px solid #17251e;
            border-radius: 12px;

            background: #ffffff;
            color: #17251e;

            font-size: 14px;
            font-weight: 800;
            text-decoration: none;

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
           3. INFORMASI PROGRES KUIS
        ========================================== */

        .progress-information {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;

            color: #17251e;
            font-size: 15px;
            font-weight: 700;
        }

        .progress-information strong {
            font-weight: 800;
            text-align: right;
        }

        .progress-track {
            height: 12px;
            overflow: hidden;
            margin-bottom: 22px;

            border-radius: 20px;
            background: #ffffff;
            border: 1px solid rgba(23, 37, 30, .12);
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            background: #287b51;
            transition: width .3s ease;
        }

        /* ==========================================
           4. KARTU PERTANYAAN
        ========================================== */

        .question-card {
            padding: 28px;

            border: 2px solid #17251e;
            border-radius: 20px;

            background: #ffffff;
            box-shadow: 6px 6px 0 #17251e;
        }

        .question-number {
            display: inline-block;
            padding: 9px 16px;

            border-radius: 20px;
            background: #e3f9ed;
            color: #245f40;

            font-size: 14px;
            font-weight: 800;
        }

        .question-title {
            margin: 17px 0 9px;

            color: #17251e;
            font-size: clamp(22px, 2.5vw, 28px);
            font-weight: 800;
            line-height: 1.4;
        }

        .question-description {
            margin: 0 0 23px;

            color: #4b5d51;
            font-size: 15px;
            line-height: 1.7;
        }

        /* ==========================================
           5. PILIHAN GAMBAR DAN VIDEO
        ========================================== */

        .media-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .media-option {
            display: block;
            min-width: 0;
            cursor: pointer;
        }

        .media-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .option-content {
            height: 100%;
            min-width: 0;
            padding: 13px;

            border: 2px solid #dce9e1;
            border-radius: 16px;

            background: #ffffff;
            transition: .2s ease;
        }

        .media-option input:checked + .option-content {
            border: 3px solid #287b51;
            background: #effcf4;
            box-shadow: 0 0 0 3px rgba(72, 185, 133, .15);
        }

        .media-option input:focus-visible + .option-content {
            outline: 3px solid #17251e;
            outline-offset: 3px;
        }

        .option-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;

            color: #17251e;
            font-size: 15px;
            font-weight: 800;
        }

        .option-check {
            display: none;
            color: #287b51;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .media-option input:checked
        + .option-content .option-check {
            display: inline;
        }

        .media-display {
            display: flex;
            width: 100%;
            min-height: 210px;

            align-items: center;
            justify-content: center;
            overflow: hidden;

            border-radius: 11px;
            background: #edf5f0;
        }

        .media-display img {
            display: block;
            width: 100%;
            max-height: 310px;
            object-fit: contain;
        }

        .media-display video {
            display: block;
            width: 100%;
            max-height: 310px;
            object-fit: contain;
            background: #17251e;
        }

        .media-display audio {
            width: 95%;
        }

        .media-empty {
            padding: 25px 10px;
            color: #4b5d51;
            font-size: 14px;
            text-align: center;
        }

        .media-caption {
            margin: 9px 0 0;
            color: #4b5d51;
            font-size: 13px;
            line-height: 1.5;
            text-align: center;
        }
                /* ==========================================
        PEMUTAR VIDEO KHUSUS KATEGORI VIDEO
        ========================================== */

        /* PEMUTAR VIDEO */
        .video-question-display {
            width: 100%;
            max-width: 480px;
            margin: 20px auto 24px;
            overflow: hidden;
            border-radius: 14px;
            background: transparent;
        }

        .video-question-player {
            display: block;
            width: 100%;
            height: auto;
            max-height: 65vh;
            margin: 0 auto;
            object-fit: contain;
            background: #17251e;
        }

        .video-answer-heading {
            margin: 20px 0 13px;
            color: #17251e;
            font-size: 17px;
            font-weight: 800;
        }

        .video-answer-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .video-answer-option .option-content {
            display: flex;
            min-height: 100px;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .video-answer-option .option-heading {
            justify-content: center;
            flex-wrap: wrap;
            margin: 0;
            font-size: 19px;
        }

        .video-answer-option .option-check {
            width: 100%;
        }

        /* ==========================================
           6. PEMUTAR AUDIO KHUSUS KATEGORI SUARA
        ========================================== */

        .audio-question-display {
            margin-bottom: 22px;
            padding: 25px;

            border: 2px solid #dce9e1;
            border-radius: 16px;

            background: #f4fff8;
            text-align: center;
        }

        .audio-question-display h3 {
            margin: 0 0 10px;

            color: #17251e;
            font-size: 19px;
            font-weight: 800;
        }

        .audio-question-display p {
            margin: 0 0 20px;

            color: #52645a;
            font-size: 14px;
            line-height: 1.7;
        }

        .audio-player {
            display: block;
            width: 100%;
            max-width: 580px;
            margin: 0 auto;
        }

        .audio-answer-card {
            display: flex;
            min-height: 105px;

            align-items: center;
            justify-content: center;

            padding: 20px;
            text-align: center;
        }

        .audio-answer-card .option-heading {
            display: block;
            margin: 0;
            font-size: 16px;
            line-height: 1.6;
        }

        .audio-answer-card .option-check {
            display: none;
            margin-top: 8px;
        }

        .audio-option input:checked
        + .audio-answer-card .option-check {
            display: block;
        }

        /* ==========================================
           7. TOMBOL KIRIM DAN BERIKUTNYA
        ========================================== */

        .submit-button,
        .next-button {
            display: block;
            width: 100%;

            margin-top: 22px;
            padding: 14px 18px;

            border: 2px solid #17251e;
            border-radius: 12px;

            background: #69cfa1;
            color: #17251e;

            font-family: inherit;
            font-size: 15px;
            font-weight: 800;

            text-align: center;
            text-decoration: none;
            cursor: pointer;

            box-shadow: 3px 3px 0 #17251e;
            transition: .2s ease;
        }

        .submit-button:hover,
        .next-button:hover {
            background: #48b985;
            transform: translateY(-2px);
        }

        .submit-button:active,
        .next-button:active {
            background: #3cae7a;
            transform: translateY(1px);
            box-shadow: none;
        }

        .submit-button:focus-visible,
        .next-button:focus-visible {
            outline: 3px solid #287b51;
            outline-offset: 3px;
        }

        /* ==========================================
           8. FEEDBACK JAWABAN
        ========================================== */

        .feedback-card {
            margin-top: 22px;
            padding: 24px;

            border: 2px solid #17251e;
            border-radius: 16px;

            background: #ffffff;
            box-shadow: 3px 3px 0 #17251e;
        }

        .feedback-card h2 {
            margin: 0 0 17px;
            font-size: 21px;
            line-height: 1.4;
        }

        .feedback-card p {
            color: #35483b;
            font-size: 15px;
            line-height: 1.8;
        }

        .feedback-card strong {
            color: #17251e;
        }

        .correct {
            color: #287b51;
        }

        .wrong {
            color: #a54337;
        }

        .error-message {
            margin: 14px 0 0;
            color: #a54337;
            font-size: 14px;
            font-weight: 700;
        }

        /* ==========================================
           9. TAMPILAN TABLET
        ========================================== */

        @media (max-width: 750px) {

            .quiz-container {
                max-width: 680px;
            }

            .question-card {
                padding: 23px;
            }

            .media-display {
                min-height: 180px;
            }
        }

        /* ==========================================
           10. TAMPILAN HP
        ========================================== */

        @media (max-width: 560px) {
            .video-question-display {
                max-width: 100%;
            }

            .quiz-page {
                padding: 18px 12px 35px;
                background-attachment: scroll;
            }

            .quiz-header {
                margin-bottom: 20px;
            }

            .back-button {
                padding: 9px 15px;
                font-size: 12px;
            }

            .category-label {
                padding: 9px 13px;
                font-size: 12px;
            }

            .progress-information {
                font-size: 13px;
            }

            .progress-track {
                height: 10px;
                margin-bottom: 18px;
            }

            .question-card {
                padding: 18px 13px;
                border-radius: 16px;
            }

            .question-number {
                font-size: 12px;
            }

            .question-title {
                margin-top: 13px;
                font-size: 21px;
            }

            .question-description {
                margin-bottom: 18px;
                font-size: 14px;
            }

            .media-options {
                gap: 10px;
            }

            .option-content {
                padding: 8px;
                border-radius: 12px;
            }

            .option-heading {
                min-height: 28px;
                font-size: 12px;
            }

            .option-check {
                font-size: 11px;
            }

            .media-display {
                min-height: 150px;
                border-radius: 9px;
            }

            .audio-question-display {
                padding: 18px 12px;
            }

            .audio-question-display h3 {
                font-size: 17px;
            }

            .audio-question-display p {
                font-size: 13px;
            }

            .audio-answer-card {
                min-height: 90px;
                padding: 12px 7px;
            }

            .audio-answer-card .option-heading {
                font-size: 13px;
            }

            .submit-button,
            .next-button {
                padding: 13px;
                font-size: 14px;
            }

            .feedback-card {
                padding: 17px;
            }

            .feedback-card h2 {
                font-size: 18px;
            }

            .feedback-card p {
                font-size: 14px;
            }
            }
            .video-question-player {
                max-height: 65vh;
            }

            .video-answer-grid {
                gap: 10px;
            }

            .video-answer-option .option-content {
                min-height: 85px;
                padding: 12px 6px;
            }

            .video-answer-option .option-heading {
                font-size: 16px;
            }

        /* HP SANGAT KECIL */
        @media (max-width: 350px) {

            .media-options {
                grid-template-columns: 1fr;
            }

            .audio-answer-card {
                min-height: 75px;
            }

            .question-title {
                font-size: 19px;
            }
        }

    </style>
</head>

<body>

@php

    // Mengambil soal yang dipilih melalui URL.
    $currentQuestionId = request()->query('question');

    $currentQuestion = $currentQuestionId
        ? $questions->firstWhere('id', (int) $currentQuestionId)
        : null;

    // Jika belum memilih soal, tampilkan soal yang belum dijawab.
    if (!$currentQuestion) {
        $currentQuestion = $questions->first(
            fn ($question) => !$answers->has($question->id)
        );
    }

    // Jika semua soal sudah dijawab, ambil soal terakhir.
    if (!$currentQuestion && $questions->isNotEmpty()) {
        $currentQuestion = $questions->last();
    }

    // Menghitung nomor soal.
    $currentIndex = $currentQuestion
        ? $questions->search(
            fn ($question) => $question->id == $currentQuestion->id
        )
        : false;

    $currentNumber = $currentIndex === false
        ? 0
        : $currentIndex + 1;

    // Mengambil jawaban yang sudah dipilih pemain.
    $currentAnswer = $currentQuestion
        ? $answers->get($currentQuestion->id)
        : null;

    // Mencari soal berikutnya yang belum dijawab.
    $nextQuestion = $currentIndex !== false
        ? $questions->slice($currentIndex + 1)->first(
            fn ($question) => !$answers->has($question->id)
        )
        : null;

    // Menghitung progres pengerjaan.
    $progress = $questions->count() > 0
        ? ($answers->count() / $questions->count()) * 100
        : 0;

@endphp


<!-- HALAMAN KUIS -->
<div class="quiz-page">

    <main class="quiz-container">

        <!-- HEADER KUIS -->
        <header class="quiz-header">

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


        @if ($currentQuestion)

            <!-- INFORMASI CHAPTER DAN NOMOR SOAL -->
            <div class="progress-information">

                <span>
                    Tingkatan: {{ $chapter->name }}
                </span>

                <strong>
                    Soal {{ $currentNumber }} dari {{ $questions->count() }}
                </strong>

            </div>


            <!-- PROGRES -->
            <div class="progress-track">

                <div
                    class="progress-fill"
                    style="width: {{ $progress }}%"
                ></div>

            </div>


            <!-- KARTU PERTANYAAN -->
            <section class="question-card">

                <span class="question-number">
                    PERTANYAAN {{ $currentNumber }}
                </span>


                <h1 class="question-title">
                    {{ $currentQuestion->question_text }}
                </h1>


                <p class="question-description">

                    @if ($category->slug === 'suara')

                        Dengarkan rekaman dengan teliti.
                        Setelah itu, pilih jawaban yang menurutmu paling tepat.

                    @elseif ($category->slug === 'video')

                        Perhatikan video berikut dengan teliti.
                        Pilih jawaban yang menurutmu paling tepat.

                    @else

                        Perhatikan kedua media berikut dengan teliti.
                        Pilih salah satu yang menurutmu paling tepat.

                    @endif

                </p>


                @if (!$currentAnswer)

                    <!-- FORM JAWABAN -->
                    <form
                        action="{{ route('play.answer', [
                            'category' => $category->slug,
                            'attempt' => $attempt->id
                        ]) }}"
                        method="POST"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="question_id"
                            value="{{ $currentQuestion->id }}"
                        >


                        @if ($category->slug === 'suara')

                            <!-- ==================================
                                 PEMUTAR AUDIO UNTUK SUARA
                            =================================== -->

                            @php

                                $questionAudio = $currentQuestion->assets
                                    ->firstWhere('asset_type', 'audio');

                            @endphp


                            <div class="audio-question-display">

                                <h3>
                                    Dengarkan Rekaman Suara
                                </h3>

                                <p>
                                    Tekan tombol putar untuk mendengarkan
                                    audio sebelum memilih jawaban.
                                </p>


                                @if ($questionAudio)

                                    <audio
                                        class="audio-player"
                                        controls
                                        preload="metadata"
                                    >

                                        <source
                                            src="{{ asset($questionAudio->asset_url) }}"
                                            type="{{ $questionAudio->mime_type ?? 'audio/mpeg' }}"
                                        >

                                        Browser kamu tidak mendukung pemutar audio.

                                    </audio>

                                @else

                                    <div class="media-empty">
                                        Audio belum tersedia.
                                    </div>

                                @endif

                            </div>


                            <!-- PILIHAN JAWABAN SUARA -->
                            <div class="media-options">

                                @foreach ($currentQuestion->options as $option)

                                    <label class="media-option audio-option">

                                        <input
                                            type="radio"
                                            name="selected_option_id"
                                            value="{{ $option->id }}"
                                            required
                                        >

                                        <div class="option-content audio-answer-card">

                                            <div class="option-heading">

                                                <span>
                                                    {{ $option->option_text }}
                                                </span>

                                                <span class="option-check">
                                                    ✓ Dipilih
                                                </span>

                                            </div>

                                        </div>

                                    </label>

                                @endforeach

                            </div>


                    @elseif ($category->slug === 'video')

                        <!-- ==================================
                            PEMUTAR VIDEO KHUSUS KATEGORI VIDEO
                        =================================== -->

                        @php
                            $questionVideo = $currentQuestion->assets
                                ->firstWhere('asset_type', 'video');
                        @endphp

                        <div class="video-question-display">

                            @if ($questionVideo)

                                <video
                                    class="video-question-player"
                                    controls
                                    playsinline
                                    preload="metadata"
                                >
                                    <source
                                        src="{{ asset($questionVideo->asset_url) }}"
                                        type="{{ $questionVideo->mime_type ?? 'video/mp4' }}"
                                    >

                                    Browser kamu tidak mendukung pemutar video.
                                </video>

                            @else

                                <div class="media-empty" style="background: #edf5f0;">
                                    Video belum tersedia.
                                </div>

                            @endif

                        </div>

                        @if ($questionVideo && $questionVideo->caption)
                            <p class="media-caption">
                                {{ $questionVideo->caption }}
                            </p>
                        @endif

                        <h3 class="video-answer-heading">
                            Menurut kamu, video tersebut termasuk apa?
                        </h3>

                        <!-- PILIHAN AI DAN ASLI -->

                        <div class="video-answer-grid">

                            @foreach ($currentQuestion->options as $option)

                                <label class="media-option video-answer-option">

                                    <input
                                        type="radio"
                                        name="selected_option_id"
                                        value="{{ $option->id }}"
                                        required
                                    >

                                    <div class="option-content">

                                        <div class="option-heading">

                                            <span>
                                                {{ $option->option_text }}
                                            </span>

                                            <span class="option-check">
                                                ✓ Dipilih
                                            </span>

                                        </div>

                                    </div>

                                </label>

                            @endforeach

                        </div>

                        @else

                            <!-- ==================================
                                KATEGORI GAMBAR
                                TAMPILAN LAMA TETAP DIPERTAHANKAN
                            =================================== -->

                            <div class="media-options">

                                @foreach ($currentQuestion->options as $option)

                                    <label class="media-option">

                                        <input
                                            type="radio"
                                            name="selected_option_id"
                                            value="{{ $option->id }}"
                                            required
                                        >

                                        <div class="option-content">

                                            <div class="option-heading">

                                                <span>
                                                    Media {{ $option->option_key }}
                                                </span>

                                                <span class="option-check">
                                                    ✓ Dipilih
                                                </span>

                                            </div>

                                            <div class="media-display">

                                                @forelse ($option->assets as $asset)

                                                    @if ($asset->asset_type === 'image')

                                                        <img
                                                            src="{{ asset($asset->asset_url) }}"
                                                            alt="{{ $asset->alt_text ?? 'Media pilihan' }}"
                                                        >

                                                    @elseif ($asset->asset_type === 'video')

                                                        <video
                                                            controls
                                                            playsinline
                                                            preload="metadata"
                                                        >
                                                            <source
                                                                src="{{ asset($asset->asset_url) }}"
                                                                type="{{ $asset->mime_type ?? 'video/mp4' }}"
                                                            >
                                                        </video>

                                                    @elseif ($asset->asset_type === 'audio')

                                                        <audio controls preload="metadata">
                                                            <source
                                                                src="{{ asset($asset->asset_url) }}"
                                                                type="{{ $asset->mime_type ?? 'audio/mpeg' }}"
                                                            >
                                                        </audio>

                                                    @endif

                                                @empty

                                                    <div class="media-empty">
                                                        Media belum ditambahkan.
                                                    </div>

                                                @endforelse

                                            </div>

                                            @if ($option->option_text)
                                                <p class="media-caption">
                                                    {{ $option->option_text }}
                                                </p>
                                            @endif

                                        </div>

                                    </label>

                                @endforeach

                            </div>

                        @endif


                        <!-- ERROR JAWABAN -->
                        @error('selected_option_id')

                            <p class="error-message">
                                {{ $message }}
                            </p>

                        @enderror


                        <!-- TOMBOL KIRIM -->
                        <button
                            type="submit"
                            class="submit-button"
                        >
                            Kirim Jawaban
                        </button>

                    </form>


                @else

                    <!-- ==================================
                         FEEDBACK JAWABAN
                    =================================== -->

                    <div class="feedback-card">

                        @if ($currentAnswer->is_correct)

                            <h2 class="correct">
                                Hebat! Jawabanmu Benar!
                            </h2>

                        @else

                            <h2 class="wrong">
                                Belum Tepat, Yuk Belajar Lagi!
                            </h2>

                        @endif


                        <p>

                            Jawaban kamu:

                            <strong>
                                {{ $currentAnswer->selected_option_text }}
                            </strong>

                        </p>


                        <p>

                            <strong>
                                Yuk, Kenali Petunjuknya!
                            </strong>

                            <br>

                            {{ $currentQuestion->explanation
                                ?? 'Perhatikan kembali media dan pelajari petunjuknya sebelum menyimpulkan.' }}

                        </p>


                        @if ($nextQuestion)

                            <a
                                href="{{ route('play.quiz', [
                                    'category' => $category->slug,
                                    'attempt' => $attempt->id
                                ]) }}?question={{ $nextQuestion->id }}"
                                class="next-button"
                            >
                                Soal Berikutnya
                            </a>

                        @endif

                    </div>

                @endif

            </section>


        @else

            <!-- JIKA SOAL BELUM TERSEDIA -->
            <section class="question-card">

                <h2>
                    Belum Ada Soal Tersedia
                </h2>

                <p>
                    Silakan kembali ke daftar tingkatan.
                </p>

                <a
                    href="{{ route('play.chapters', [
                        'category' => $category->slug
                    ]) }}"
                    class="back-button"
                >
                    Kembali
                </a>

            </section>

        @endif

    </main>

</div>

</body>
</html>
