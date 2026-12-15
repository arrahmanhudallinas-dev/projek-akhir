<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengerjaan - CekDulu</title>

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
            padding: 18px 5%;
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
            background: #83efbd;
            border: 2px solid #111;
            border-radius: 9px;
            color: #111;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            margin-bottom: 8px;
            font-size: 27px;
        }

        .heading p {
            color: #68736d;
            line-height: 1.6;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 25px;
        }

        .summary-card {
            padding: 18px;
            background: white;
            border: 2px solid #111;
            border-radius: 14px;
            box-shadow: 3px 3px 0 #111;
        }

        .summary-card span {
            display: block;
            margin-bottom: 9px;
            color: #68736d;
            font-size: 12px;
        }

        .summary-card strong {
            font-size: 25px;
            color: #45b983;
        }

        .question-card {
            margin-bottom: 20px;
            padding: 22px;
            background: white;
            border: 2px solid #111;
            border-radius: 16px;
            box-shadow: 3px 3px 0 #111;
        }

        .question-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .question-number {
            font-size: 13px;
            font-weight: bold;
            color: #53645a;
        }

        .status {
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status.correct {
            background: #e3f8eb;
            color: #287b51;
        }

        .status.wrong {
            background: #fff0ed;
            color: #b45345;
        }

        .question-text {
            margin-bottom: 18px;
            font-size: 17px;
            line-height: 1.6;
        }

        .options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .option {
            padding: 12px;
            border: 1px solid #dce9e1;
            border-radius: 12px;
            background: #f8fcf9;
        }

        .option.selected {
            border: 2px solid #c45a4d;
            background: #fff6f3;
        }

        .option.correct-option {
            border: 2px solid #45b983;
            background: #f0fff5;
        }

        .option-label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: bold;
        }

        .option img {
            display: block;
            width: 100%;
            max-height: 240px;
            object-fit: contain;
            border-radius: 8px;
            background: #edf3ef;
        }

        .option video {
            width: 100%;
            max-height: 240px;
        }

        .option audio {
            width: 100%;
        }

        .media-caption {
            margin-top: 8px;
            color: #68736d;
            font-size: 12px;
        }

        .answer-details {
            display: grid;
            gap: 10px;
        }

        .answer-box {
            padding: 13px;
            border-radius: 10px;
            background: #f1f7f3;
        }

        .answer-box.correct-answer {
            background: #e7f8ed;
        }

        .answer-box.wrong-answer {
            background: #fff1ed;
        }

        .answer-box small {
            display: block;
            margin-bottom: 6px;
            color: #68736d;
            font-size: 11px;
            font-weight: bold;
        }

        .answer-box strong {
            font-size: 14px;
            line-height: 1.6;
        }

        .explanation {
            margin-top: 13px;
            padding: 14px;
            border-left: 4px solid #45b983;
            border-radius: 8px;
            background: #f5fbf7;
        }

        .explanation strong {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .explanation p {
            color: #53645a;
            font-size: 13px;
            line-height: 1.7;
        }

        .empty {
            padding: 35px;
            border-radius: 14px;
            background: white;
            text-align: center;
            color: #68736d;
        }

        @media(max-width: 700px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                width: 93%;
            }
        }

        @media(max-width: 480px) {
            .options {
                grid-template-columns: 1fr;
            }

            .question-card {
                padding: 16px 12px;
            }

            .question-text {
                font-size: 15px;
            }

            .navbar {
                padding: 15px 4%;
            }

            .logo {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">
        Cek<span>Dulu</span> Admin
    </div>

    <a
        href="{{ route('admin.analytics.players.show', $attempt->user_id) }}"
        class="back-button"
    >
        ← Kembali
    </a>
</header>

<main class="container">

    <section class="heading">
        <h1>Detail Pengerjaan Kuis</h1>

        <p>
            Pemain: <strong>{{ $userName }}</strong><br>
            Kategori: {{ $attempt->chapter->mediaCategory->name }}<br>
            Chapter: {{ $attempt->chapter->name }}
        </p>
    </section>

    <section class="summary">

        <div class="summary-card">
            <span>Nilai Akhir</span>
            <strong>{{ $attempt->score ?? 0 }}</strong>
        </div>

        <div class="summary-card">
            <span>Total Soal</span>
            <strong>{{ $attempt->total_questions }}</strong>
        </div>

        <div class="summary-card">
            <span>Jawaban Benar</span>
            <strong>{{ $attempt->correct_answers }}</strong>
        </div>

        <div class="summary-card">
            <span>Jawaban Salah</span>
            <strong>{{ $attempt->wrong_answers }}</strong>
        </div>

    </section>

    <section>

        <h2 style="margin-bottom: 17px;">
            Rincian Jawaban Pemain
        </h2>

        @forelse ($answers as $index => $answer)

            @php
                $options = $answer->question->options;

                $correctOption = $options->firstWhere(
                    'is_correct',
                    true
                );

                $selectedOption = $options->firstWhere(
                    'id',
                    $answer->selected_option_id
                );
            @endphp

            <article class="question-card">

                <div class="question-top">

                    <span class="question-number">
                        SOAL {{ $index + 1 }}
                    </span>

                    @if ($answer->is_correct)
                        <span class="status correct">
                            ✓ BENAR
                        </span>
                    @else
                        <span class="status wrong">
                            ✕ SALAH
                        </span>
                    @endif

                </div>

                <h3 class="question-text">
                    {{ $answer->question->question_text }}
                </h3>

                <div class="options">

                    @foreach ($options as $option)

                        <div class="option
                            @if ($option->is_correct)
                                correct-option
                            @elseif ($option->id == $answer->selected_option_id)
                                selected
                            @endif
                        ">

                            <span class="option-label">
                                PILIHAN {{ $option->option_key }}

                                @if ($option->id == $answer->selected_option_id)
                                    · DIPILIH PEMAIN
                                @endif
                            </span>

                            @foreach ($option->assets as $asset)

                                @if ($asset->asset_type === 'image')
                                    <img
                                        src="{{ asset($asset->asset_url) }}"
                                        alt="{{ $asset->alt_text ?? 'Media pilihan' }}"
                                    >

                                @elseif ($asset->asset_type === 'video')
                                    <video controls playsinline>
                                        <source
                                            src="{{ asset($asset->asset_url) }}"
                                            type="{{ $asset->mime_type ?? 'video/mp4' }}"
                                        >
                                    </video>

                                @elseif ($asset->asset_type === 'audio')
                                    <audio controls>
                                        <source
                                            src="{{ asset($asset->asset_url) }}"
                                            type="{{ $asset->mime_type ?? 'audio/mpeg' }}"
                                        >
                                    </audio>
                                @endif

                            @endforeach

                            @if ($option->option_text)
                                <p class="media-caption">
                                    {{ $option->option_text }}
                                </p>
                            @endif

                        </div>

                    @endforeach

                </div>

                <div class="answer-details">

                    <div class="answer-box
                        {{ $answer->is_correct
                            ? 'correct-answer'
                            : 'wrong-answer' }}">

                        <small>JAWABAN PEMAIN</small>

                        <strong>
                            {{ $answer->selected_option_text
                                ?? 'Tidak tersedia' }}
                        </strong>

                    </div>

                    @if (!$answer->is_correct)

                        <div class="answer-box correct-answer">

                            <small>JAWABAN YANG BENAR</small>

                            <strong>
                                {{ $correctOption->option_text
                                    ?? $correctOption->option_key
                                    ?? 'Tidak tersedia' }}
                            </strong>

                        </div>

                    @endif

                </div>

                <div class="explanation">

                    <strong>💡 Penjelasan Pembelajaran</strong>

                    <p>
                        {{ $answer->question->explanation
                            ?? 'Belum ada penjelasan untuk soal ini.' }}
                    </p>

                </div>

            </article>

        @empty

            <div class="empty">
                <h3>Belum Ada Jawaban</h3>
                <p>Data jawaban untuk percobaan ini belum tersedia.</p>
            </div>

        @endforelse

    </section>

</main>

</body>
</html>
