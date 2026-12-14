<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Instruksi Kuis - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .instruction-page {
            min-height: 100vh;
            padding: 25px 18px 50px;
            background: #f4fff9;
            font-family: 'Poppins', sans-serif;
        }

        .instruction-container {
            max-width: 700px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #222;
            font-weight: 600;
            text-decoration: none;
        }

        .instruction-card {
            padding: 25px;
            border: 2px solid #202020;
            border-radius: 22px;
            background: white;
            box-shadow: 5px 5px 0 #202020;
        }

        .instruction-heading {
            margin-bottom: 25px;
            text-align: center;
        }

        .instruction-icon {
            display: flex;
            width: 75px;
            height: 75px;
            margin: 0 auto 15px;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #d9fbe9;
            font-size: 38px;
        }

        .instruction-heading h1 {
            margin-bottom: 8px;
            color: #17251e;
            font-size: clamp(24px, 5vw, 32px);
        }

        .instruction-heading p {
            color: #64736b;
            font-size: 14px;
        }

        .chapter-label {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            border-radius: 20px;
            background: #e5f8ed;
            color: #28734c;
            font-size: 13px;
            font-weight: 700;
        }

        .quiz-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 25px;
        }

        .summary-item {
            padding: 17px 10px;
            border: 1px solid #dce9e1;
            border-radius: 14px;
            background: #f6fff9;
            text-align: center;
        }

        .summary-item strong {
            display: block;
            margin-bottom: 5px;
            color: #28734c;
            font-size: 24px;
        }

        .summary-item span {
            color: #64736b;
            font-size: 13px;
        }

        .instruction-list h2 {
            margin-bottom: 15px;
            font-size: 19px;
        }

        .instruction-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            color: #4e5d54;
            font-size: 14px;
            line-height: 1.7;
        }

        .instruction-number {
            display: flex;
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #83efbf;
            color: #17251e;
            font-weight: 700;
        }

        .start-button {
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #202020;
            border-radius: 13px;
            background: #83efbf;
            color: #17251e;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            opacity: 1;
            transition: .2s ease;
        }

        .start-button:hover {
            background: #69cfa1;
            transform: translateY(-2px);
        }

        .notice {
            margin-top: 12px;
            color: #78847d;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 420px) {
            .instruction-card {
                padding: 20px 16px;
            }
        }
    </style>
</head>

<body>

<div class="instruction-page">
    <main class="instruction-container">

        <a
            href="{{ route('play.chapters', ['category' => $category->slug]) }}"
            class="back-link"
        >
            ← Kembali ke Chapter
        </a>

        <section class="instruction-card">

            <header class="instruction-heading">

                <div class="instruction-icon">
                    @switch($category->slug)
                        @case('gambar')
                            🖼️
                            @break

                        @case('video')
                            🎬
                            @break

                        @case('suara')
                            🎧
                            @break

                        @default
                            ✨
                    @endswitch
                </div>

                <h1>Siap untuk Kuis?</h1>

                <p>
                    Yuk, uji pengetahuanmu bersama CekDulu!
                </p>

                <span class="chapter-label">
                    {{ $category->name }} · Chapter {{ $chapter->chapter_number }}
                    : {{ $chapter->name }}
                </span>

            </header>

            <div class="quiz-summary">

                <div class="summary-item">
                    <strong>{{ $totalQuestions }}</strong>
                    <span>Jumlah Soal</span>
                </div>

                <div class="summary-item">
                    <strong>AI</strong>
                    <span>Topik Pembelajaran</span>
                </div>

            </div>

            <div class="instruction-list">

                <h2>Petunjuk Pengerjaan</h2>

                <div class="instruction-item">
                    <span class="instruction-number">1</span>
                    <span>Baca setiap pertanyaan dengan teliti sebelum memilih jawaban.</span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">2</span>
                    <span>Pilih salah satu jawaban yang menurutmu paling tepat.</span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">3</span>
                    <span>Perhatikan penjelasan setelah menjawab agar kamu memahami alasannya.</span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">4</span>
                    <span>Selesaikan semua soal untuk melihat hasil kuismu.</span>
                </div>

            </div>

            @if ($totalQuestions > 0)

                <form
                    action="{{ route('play.start', [
                        'category' => $category->slug,
                        'chapter' => $chapter->id
                    ]) }}"
                    method="POST"
                >
                    @csrf

                    <button type="submit" class="start-button">
                        Mulai Kuis →
                    </button>
                </form>

                <p class="notice">
                    Semangat! Kerjakan semua soal dan raih hasil terbaikmu.
                </p>

            @else

                <button type="button" class="start-button" disabled>
                    Soal Belum Tersedia
                </button>

                <p class="notice">
                    Belum ada soal aktif untuk chapter ini.
                </p>

            @endif

        </section>

    </main>
</div>

</body>
</html>