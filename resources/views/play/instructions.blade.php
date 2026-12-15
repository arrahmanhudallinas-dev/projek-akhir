
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Instruksi Kuis - CekDulu</title>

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

        .instruction-page {
            min-height: 100vh;
            padding: 25px 18px 40px;

            background-color: #f4fff9;
            background-image: url('{{ asset('images/LatarPutih.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .instruction-container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }

        /* ==========================================
           2. TOMBOL KEMBALI
        ========================================== */

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 22px;
            padding: 9px 19px;

            border: 2px solid #17251e;
            border-radius: 11px;

            background: #ffffff;
            color: #17251e;

            text-decoration: none;
            font-size: 12px;
            font-weight: 700;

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

        .back-button:focus-visible {
            outline: 3px solid #347b58;
            outline-offset: 3px;
        }

        /* ==========================================
           3. KARTU UTAMA
        ========================================== */

        .instruction-card {
            padding: 25px;

            border: 2px solid #202020;
            border-radius: 22px;

            background: #ffffff;
            box-shadow: 5px 5px 0 #202020;
        }

        /* ==========================================
           4. IKON SESUAI KATEGORI DAN TINGKATAN
        ========================================== */

        .instruction-heading {
            margin-bottom: 25px;
            text-align: center;
        }

        /* Kotak ikon mengikuti bentuk gambar kartu Chapter */
        .instruction-icon {
            display: flex;

            width: 88px;
            height: 72px;

            margin: 0 auto 17px;

            align-items: center;
            justify-content: center;

            overflow: hidden;

            border: 1.5px solid #222222;
            border-radius: 12px;

            background: #e9fbf1;
        }

        /* Gambar memenuhi kotak dengan sudut membulat */
        .instruction-icon img {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: cover;
            object-position: center;

            border-radius: 10px;
        }

        /* Ikon cadangan jika gambar belum tersedia */
        .instruction-icon .emoji-icon {
            font-size: 36px;
            line-height: 1;
        }

        .instruction-heading h1 {
            margin: 0 0 8px;

            color: #17251e;
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 800;
        }

        .instruction-heading p {
            margin: 0;

            color: #46594d;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Label kategori dan tingkatan */
        .chapter-label {
            display: inline-block;

            margin-top: 15px;
            padding: 8px 15px;

            border-radius: 20px;
            background: #e5f8ed;

            color: #28734c;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
        }

        /* ==========================================
           5. RINGKASAN KUIS
        ========================================== */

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
            color: #46594d;
            font-size: 13px;
        }

        /* ==========================================
           6. PETUNJUK PENGERJAAN
        ========================================== */

        .instruction-list h2 {
            margin: 0 0 15px;

            color: #17251e;
            font-size: 19px;
            font-weight: 800;
        }

        .instruction-item {
            display: flex;
            align-items: flex-start;

            gap: 12px;
            margin-bottom: 15px;

            color: #405348;
            font-size: 14px;
            line-height: 1.7;
        }

        /* Nomor petunjuk */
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
            font-weight: 800;
        }

        /* ==========================================
           7. TOMBOL MULAI KUIS
        ========================================== */

        .start-button {
            display: block;
            width: 100%;

            margin-top: 20px;
            padding: 15px;

            border: 2px solid #202020;
            border-radius: 13px;

            background: #83efbf;
            color: #17251e;

            font-family: inherit;
            font-size: 16px;
            font-weight: 800;

            text-align: center;
            cursor: pointer;

            transition: .2s ease;
        }

        .start-button:hover:not(:disabled) {
            background: #69cfa1;
            transform: translateY(-2px);
        }

        .start-button:active:not(:disabled) {
            transform: translateY(1px);
        }

        .start-button:disabled {
            cursor: not-allowed;
            background: #e8eeea;
            color: #77827b;
        }

        /* Pesan penyemangat */
        .notice {
            margin: 12px 0 0;

            color: #64736b;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        /* ==========================================
           8. TAMPILAN HP
        ========================================== */

        @media (max-width: 560px) {

            .instruction-page {
                padding: 18px 12px 25px;
                background-attachment: scroll;
            }

            .back-button {
                margin-bottom: 17px;
            }

            .instruction-card {
                padding: 22px 17px;
                border-radius: 18px;
            }

            .instruction-heading {
                margin-bottom: 20px;
            }

            .instruction-icon {
                width: 82px;
                height: 67px;
                border-radius: 12px;
            }

            .instruction-heading h1 {
                font-size: 25px;
            }

            .instruction-heading p {
                font-size: 13px;
            }

            .chapter-label {
                font-size: 11px;
            }

            .quiz-summary {
                gap: 9px;
                margin-bottom: 21px;
            }

            .summary-item {
                padding: 13px 7px;
            }

            .summary-item strong {
                font-size: 21px;
            }

            .summary-item span {
                font-size: 12px;
            }

            .instruction-list h2 {
                font-size: 17px;
            }

            .instruction-item {
                gap: 9px;
                margin-bottom: 12px;

                font-size: 13px;
                line-height: 1.6;
            }

            .instruction-number {
                width: 25px;
                height: 25px;
                font-size: 12px;
            }

            .start-button {
                padding: 13px;
                font-size: 14px;
            }
        }

        /* HP sangat kecil */
        @media (max-width: 350px) {

            .instruction-card {
                padding: 18px 13px;
            }

            .instruction-item {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="instruction-page">

    <main class="instruction-container">

        @php

            /* ==========================================
               9. PEMETAAN GAMBAR SETIAP KATEGORI
            ========================================== */

            $chapterImages = [

                // KATEGORI GAMBAR: Ikon lama tetap dipakai
                'gambar' => [
                    'hewan' => 'images/tingkatan/iconCat.png',
                    'manusia' => 'images/tingkatan/kakakaaa.png',
                    'alam' => 'images/tingkatan/alam.png',
                    'makanan-dan-benda' => 'images/tingkatan/pakan.png',
                    'bangunan-dan-tempat' => 'images/tingkatan/bangunan.png',
                ],

                // KATEGORI VIDEO: Menggunakan ikon baru
                'video' => [
                    'hewan' => 'images/tingkatan/cogCat.png',
                    'manusia' => 'images/tingkatan/king.png',
                    'alam' => 'images/tingkatan/alam.png',
                    'transportasi' => 'images/tingkatan/trans.png',
                    'aktivitas-sehari-hari' => 'images/tingkatan/aktv.png',
                ],

                // KATEGORI SUARA: Menggunakan ikon serupa
                'suara' => [
                    'suara-hewan' => 'images/tingkatan/cogCat.png',
                    'suara-manusia' => 'images/tingkatan/king.png',
                    'musik-dan-instrumen' => 'images/tingkatan/suara-musik.png',
                    'suara-alam' => 'images/tingkatan/alam.png',
                    'suara-buatan-ai' => 'images/tingkatan/suara-ai.png',
                ],

            ];

            /* ==========================================
               10. IKON CADANGAN
            ========================================== */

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

            // Mengambil gambar berdasarkan kategori dan tingkatan
            $instructionIconPath =
                $chapterImages[$category->slug][$chapter->slug] ?? null;

            // Memeriksa apakah file gambar tersedia
            $instructionIconExists = $instructionIconPath &&
                file_exists(public_path($instructionIconPath));

            // Mengambil ikon cadangan
            $instructionIcon = $chapterIcons[$chapter->slug] ?? '✨';

        @endphp

        <!-- ==========================================
             11. TOMBOL KEMBALI KE CHAPTER
        ========================================== -->

        <a
            href="{{ route('play.chapters', ['category' => $category->slug]) }}"
            class="back-button"
        >
            Kembali ke Tingkatan
        </a>

        <!-- ==========================================
             12. KARTU UTAMA PETUNJUK KUIS
        ========================================== -->

        <section class="instruction-card">

            <!-- JUDUL DAN IKON CHAPTER -->
            <header class="instruction-heading">

                <!-- Ikon berubah mengikuti chapter -->
                <div class="instruction-icon">

                    @if ($instructionIconExists)

                        <img
                            src="{{ asset($instructionIconPath) }}"
                            alt="Ikon {{ $chapter->name }}"
                        >

                    @else

                        <span class="emoji-icon">
                            {{ $instructionIcon }}
                        </span>

                    @endif

                </div>

                <h1>Siap untuk Kuis?</h1>

                <p>
                    Yuk, uji pengetahuanmu bersama CekDulu!
                </p>

                <!-- Informasi kategori dan tingkatan -->
                <span class="chapter-label">
                    {{ $category->name }} · Tingkatan {{ $chapter->chapter_number }}:
                    {{ $chapter->name }}
                </span>

            </header>

            <!-- RINGKASAN KUIS -->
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

            <!-- PETUNJUK PENGERJAAN -->
            <div class="instruction-list">

                <h2>Petunjuk Pengerjaan</h2>

                <div class="instruction-item">
                    <span class="instruction-number">1</span>
                    <span>
                        Baca setiap pertanyaan dengan teliti sebelum memilih jawaban.
                    </span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">2</span>
                    <span>
                        Pilih salah satu jawaban yang menurutmu paling tepat.
                    </span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">3</span>
                    <span>
                        Perhatikan penjelasan setelah menjawab agar kamu memahami alasannya.
                    </span>
                </div>

                <div class="instruction-item">
                    <span class="instruction-number">4</span>
                    <span>
                        Selesaikan semua soal untuk melihat hasil kuismu.
                    </span>
                </div>

            </div>

            <!-- TOMBOL MULAI KUIS -->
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
                        Mulai Kuis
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
                    Belum ada soal aktif untuk tingkatan ini.
                </p>

            @endif

        </section>

    </main>

</div>

</body>
</html>
