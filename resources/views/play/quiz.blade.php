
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

        .quiz-page {
            min-height: 100vh;
            padding: 25px 15px 45px;
            background: #83efbf;
        }

        .quiz-container {
            max-width: 850px;
            margin: auto;
        }

        .quiz-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 10px;
        }

        .back-button {
            padding: 10px 18px;
            border: 2px solid #17251e;
            border-radius: 11px;
            color: #17251e;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .category-label {
            padding: 9px 15px;
            border-radius: 30px;
            background: white;
            font-size: 12px;
            font-weight: 800;
        }

        .progress-information {
            display: flex;
            justify-content: space-between;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 700;
            gap: 10px;
        }

        .progress-track {
            height: 10px;
            overflow: hidden;
            border-radius: 20px;
            background: white;
            margin-bottom: 22px;
        }

        .progress-fill {
            height: 100%;
            background: #287b51;
            transition: width .3s ease;
        }

        .question-card {
            padding: 26px;
            border: 2px solid #17251e;
            border-radius: 20px;
            background: white;
            box-shadow: 6px 6px 0 rgba(23,37,30,.15);
        }

        .question-number {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            background: #e3f9ed;
            color: #28734c;
            font-size: 12px;
            font-weight: 800;
        }

        .question-title {
            margin: 15px 0 8px;
            font-size: clamp(19px, 4vw, 25px);
            line-height: 1.5;
        }

        .question-description {
            margin-bottom: 22px;
            color: #718078;
            font-size: 13px;
            line-height: 1.6;
        }

        /* =================================
           TAMPILAN KATEGORI GAMBAR
        ================================= */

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
            opacity: 0;
        }

        .option-content {
            height: 100%;
            padding: 12px;
            border: 2px solid #dce9e1;
            border-radius: 16px;
            background: white;
            transition: .2s;
        }

        .media-option input:checked + .option-content {
            border: 3px solid #287b51;
            background: #effcf4;
            box-shadow: 0 0 0 3px rgba(72,185,133,.15);
        }

        .media-option input:focus-visible + .option-content {
            outline: 3px solid #17251e;
        }

        .option-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 800;
            gap: 5px;
        }

        .option-check {
            display: none;
            color: #287b51;
            white-space: nowrap;
        }

        .media-option input:checked
        + .option-content .option-check {
            display: inline;
        }

        .media-display {
            display: flex;
            min-height: 170px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 11px;
            background: #edf5f0;
        }

        .media-display img,
        .media-display video {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
        }

        .media-display audio {
            width: 95%;
        }

        .media-empty {
            padding: 25px 10px;
            color: #718078;
            font-size: 12px;
            text-align: center;
        }

        .media-caption {
            color: #718078;
            font-size: 11px;
            text-align: center;
        }

        /* =================================
           TAMPILAN KATEGORI VIDEO
        ================================= */

        .question-video {
            width: 100%;
            margin: 18px 0 22px;
            overflow: hidden;
            border-radius: 14px;
            background: #17251e;
        }

        .question-video video {
            display: block;
            width: 100%;
            max-height: 420px;
            aspect-ratio: 16 / 9;
            object-fit: contain;
            background: #17251e;
        }

        .video-caption {
            margin-top: 9px;
            color: #718078;
            font-size: 12px;
            text-align: center;
        }

        .video-answer-title {
            margin: 22px 0 13px;
            font-size: 15px;
            font-weight: 800;
        }

        .video-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .video-option .option-content {
            display: flex;
            min-height: 95px;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 18px;
        }

        .video-option .option-heading {
            margin: 0;
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
            font-size: 16px;
        }

        .video-option .option-check {
            width: 100%;
            font-size: 12px;
        }

        /* =================================
           TOMBOL DAN FEEDBACK
        ================================= */

        .submit-button,
        .next-button {
            display: block;
            width: 100%;
            margin-top: 22px;
            padding: 15px;
            border: 2px solid #17251e;
            border-radius: 12px;
            background: #69cfa1;
            color: #17251e;
            font-family: inherit;
            font-size: 14px;
            font-weight: 800;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover,
        .next-button:hover {
            background: #4fc28d;
            transform: translateY(-2px);
        }

        .feedback-card {
            margin-top: 22px;
            padding: 22px;
            border: 2px solid #17251e;
            border-radius: 16px;
            background: white;
        }

        .feedback-card p {
            color: #4e5d54;
            font-size: 14px;
            line-height: 1.8;
        }

        .correct {
            color: #287b51;
        }

        .wrong {
            color: #b45345;
        }

        /* =================================
           RESPONSIVE MOBILE
        ================================= */

        @media (max-width: 560px) {
            .quiz-page {
                padding: 18px 12px 35px;
            }

            .question-card {
                padding: 17px 12px;
            }

            .media-options,
            .video-options {
                gap: 10px;
            }

            .option-content {
                padding: 8px;
            }

            .media-display {
                min-height: 120px;
            }

            .media-display img,
            .media-display video {
                max-height: 210px;
            }

            .question-video video {
                max-height: 250px;
            }

            .progress-information {
                font-size: 11px;
            }

            .video-option .option-content {
                min-height: 80px;
                padding: 12px 5px;
            }

            .video-option .option-heading {
                font-size: 14px;
            }

            .feedback-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

@php
    $currentQuestionId = request()->query('question');

    $currentQuestion = $currentQuestionId
        ? $questions->firstWhere('id', (int) $currentQuestionId)
        : null;

    if (!$currentQuestion) {
        $currentQuestion = $questions->first(
            fn ($question) => !$answers->has($question->id)
        );
    }

    if (!$currentQuestion && $questions->isNotEmpty()) {
        $currentQuestion = $questions->last();
    }

    $currentIndex = $currentQuestion
        ? $questions->search(
            fn ($question) => $question->id == $currentQuestion->id
        )
        : false;

    $currentNumber = $currentIndex === false
        ? 0
        : $currentIndex + 1;

    $currentAnswer = $currentQuestion
        ? $answers->get($currentQuestion->id)
        : null;

    $nextQuestion = $currentIndex !== false
        ? $questions->slice($currentIndex + 1)->first(
            fn ($question) => !$answers->has($question->id)
        )
        : null;

    $progress = $questions->count() > 0
        ? ($answers->count() / $questions->count()) * 100
        : 0;
@endphp

<div class="quiz-page">
    <main class="quiz-container">

        <header class="quiz-header">
            <a href="{{ route('play.chapters', [
                'category' => $category->slug
            ]) }}" class="back-button">
                &lt; Kembali
            </a>

            <span class="category-label">
                {{ $category->name }}
            </span>
        </header>

        @if ($currentQuestion)

            <div class="progress-information">
                <span>Chapter: {{ $chapter->name }}</span>

                <strong>
                    Soal {{ $currentNumber }} dari {{ $questions->count() }}
                </strong>
            </div>

            <div class="progress-track">
                <div class="progress-fill"
                     style="width: {{ $progress }}%">
                </div>
            </div>

            <section class="question-card">

                <span class="question-number">
                    PERTANYAAN {{ $currentNumber }}
                </span>

                <h1 class="question-title">
                    {{ $currentQuestion->question_text }}
                </h1>

                <p class="question-description">
                    @if ($category->slug === 'video')
                        Tonton video berikut dengan teliti.
                        Setelah itu, tentukan apakah video tersebut
                        dibuat oleh AI atau merupakan rekaman asli.
                    @else
                        Perhatikan kedua media berikut dengan teliti.
                        Pilih salah satu yang menurutmu paling tepat.
                    @endif
                </p>

                @if (!$currentAnswer)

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

                        {{-- =================================
                             KATEGORI VIDEO
                        ================================== --}}

                        @if ($category->slug === 'video')

                            @php
                                $questionVideo = $currentQuestion->assets
                                    ->firstWhere('asset_type', 'video');
                            @endphp

                            <div class="question-video">

                                @if ($questionVideo)

                                    <video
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

                                    <div class="media-empty">
                                        Video belum ditambahkan.
                                    </div>

                                @endif

                            </div>

                            @if ($questionVideo && $questionVideo->caption)
                                <p class="video-caption">
                                    {{ $questionVideo->caption }}
                                </p>
                            @endif

                            <h3 class="video-answer-title">
                                Menurut kamu, video tersebut termasuk apa?
                            </h3>

                            <div class="video-options">

                                @foreach ($currentQuestion->options as $option)

                                    <label class="media-option video-option">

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

                        {{-- =================================
                             KATEGORI GAMBAR
                             TAMPILAN LAMA DIPERTAHANKAN
                        ================================== --}}

                        @else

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

                                                        <video controls playsinline preload="metadata">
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

                        @error('selected_option_id')
                            <p style="color:#b45345;">
                                {{ $message }}
                            </p>
                        @enderror

                        <button type="submit" class="submit-button">
                            Kirim Jawaban →
                        </button>

                    </form>

                @else

                    {{-- =================================
                         FEEDBACK JAWABAN
                    ================================== --}}

                    <div class="feedback-card">

                        @if ($currentAnswer->is_correct)

                            <h2 class="correct">
                                🎉 Hebat! Jawabanmu Benar!
                            </h2>

                        @else

                            <h2 class="wrong">
                                📚 Belum Tepat, Yuk Belajar Lagi!
                            </h2>

                        @endif

                        <p>
                            Jawaban kamu:
                            <strong>
                                {{ $currentAnswer->selected_option_text }}
                            </strong>
                        </p>

                        <p>
                            <strong>Yuk, Kenali Petunjuknya!</strong><br>

                            {{ $currentQuestion->explanation
                                ?? 'Amati kembali media dan perhatikan detailnya sebelum menyimpulkan.' }}
                        </p>

                        @if ($nextQuestion)

                            <a
                                href="{{ route('play.quiz', [
                                    'category' => $category->slug,
                                    'attempt' => $attempt->id
                                ]) }}?question={{ $nextQuestion->id }}"
                                class="next-button"
                            >
                                Soal Berikutnya →
                            </a>

                        @else

                            <p>
                                Kamu sudah menyelesaikan semua soal
                                dalam chapter ini!
                            </p>

                        @endif

                    </div>

                @endif

            </section>

        @else

            <div class="question-card">
                <h2>Belum ada soal tersedia.</h2>
                <p>Silakan kembali ke daftar chapter.</p>
            </div>

        @endif

    </main>
</div>

</body>
</html>
