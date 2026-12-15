
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tingkatan {{ $category->name }} - CekDulu</title>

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

        /* BACKGROUND HALAMAN */
        .chapter-page {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
            padding: 30px 20px 42px;

            background-color: #83efbf;
            background-image: url('{{ asset('images/latar-hijau.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* KONTEN UTAMA */
        .chapter-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }

        /* TOMBOL KEMBALI */
        .chapter-top {
            display: flex;
            align-items: center;
            justify-content: flex-start;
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
            text-decoration: none;
            font-size: 13px;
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

        /* JUDUL HALAMAN */
        .chapter-heading {
            margin: 25px 0 22px;
            text-align: center;
        }

        .chapter-heading h1 {
            margin: 0 0 7px;
            color: #17251e;
            font-size: clamp(22px, 3vw, 29px);
            font-weight: 800;
            line-height: 1.25;
        }

        .chapter-heading p {
            margin: 0;
            color: #355c47;
            font-size: 13px;
            line-height: 1.5;
        }

        /* PANEL UTAMA: BAYANGAN HITAM */
        .chapter-panel {
            min-height: 0;
            padding: 24px;

            border: 2px solid #17251e;
            border-radius: 20px;

            background: rgba(255, 255, 255, .96);

            /* Bayangan hitam dibuat tegas */
            box-shadow: 6px 6px 0 #17251e;
        }

        /* SUSUNAN KARTU */
        .chapter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px 18px;
        }

        .chapter-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            align-items: stretch;
            padding: 8px;

            border: 1.5px solid #dce9e1;
            border-radius: 15px;

            background: #ffffff;
            color: #17251e;
            text-decoration: none;
            transition: .2s ease;
        }

        .chapter-card:hover {
            border-color: #48b985;
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(40, 130, 90, .12);
        }

        /* CHAPTER KELIMA DI TENGAH */
        .chapter-card:last-child:nth-child(5) {
            grid-column: 2 / span 2;
            justify-self: center;
            width: 180px;
        }

        /* CHAPTER TERKUNCI */
        .chapter-card-locked {
            cursor: not-allowed;
            background: #f8fbf9;
            border-color: #e3ebe6;
        }

        .chapter-card-locked:hover {
            border-color: #e3ebe6;
            transform: none;
            box-shadow: none;
        }

        .chapter-card-locked .chapter-image {
            background: #f0f4f1;
        }

        .chapter-card-locked .chapter-icon-image,
        .chapter-card-locked .chapter-icon {
            filter: grayscale(1);
            opacity: .48;
        }

        .chapter-card-locked:hover .chapter-icon,
        .chapter-card-locked:hover .chapter-icon-image {
            transform: none;
        }

        /* IKON GEMBOK */
        .lock-badge {
            position: absolute;
            top: 7px;
            right: 7px;
            z-index: 11;

            display: flex;
            width: 26px;
            height: 26px;
            align-items: center;
            justify-content: center;

            border: 1px solid #d8e0db;
            border-radius: 50%;
            background: #ffffff;
            font-size: 13px;
        }

        .chapter-card-locked .play-button,
        .chapter-card-locked:hover .play-button {
            background: #e8eeea;
            color: #77827b;
        }

        /* KOTAK GAMBAR */
        .chapter-image {
            position: relative;
            display: flex;
            width: 100%;
            aspect-ratio: 1 / .82;
            align-items: center;
            justify-content: center;
            overflow: hidden;

            border: 1.5px solid #222222;
            border-radius: 12px;
            background: #e9fbf1;
        }

        .chapter-icon-image {
            display: block;
            width: 100%;
            height: 100%;
            max-width: 100%;

            object-fit: cover;
            object-position: center;
            border-radius: 10px;
            transition: .2s ease;
        }

        .chapter-card:hover .chapter-icon-image {
            transform: scale(1.035);
        }

        .chapter-icon {
            font-size: 48px;
            line-height: 1;
            transition: .2s ease;
        }

        .chapter-card:hover .chapter-icon {
            transform: scale(1.06);
        }

        /* NOMOR TINGKATAN */
        .chapter-number {
            position: absolute;
            top: 7px;
            left: 7px;
            z-index: 10;

            display: flex;
            width: 29px;
            height: 29px;
            align-items: center;
            justify-content: center;

            border: 2px solid #111111;
            border-radius: 50%;
            background: #ffffff;
            color: #111111;

            font-size: 13px;
            font-weight: 900;
            opacity: 1;
            visibility: visible;
        }

        /* INFORMASI TINGKATAN */
        .chapter-info {
            flex: 1;
            padding: 9px 2px 6px;
            text-align: center;
        }

        .chapter-name {
            display: block;
            min-height: 36px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .chapter-count {
            display: block;
            margin-top: 3px;
            color: #52645a;
            font-size: 10px;
        }

        /* TOMBOL BERMAIN */
        .play-button {
            display: block;
            width: 100%;
            margin-top: 5px;
            padding: 9px 7px;

            border-radius: 9px;
            background: #69cfa1;
            color: #17251e;

            font-size: 11px;
            font-weight: 800;
            text-align: center;
            transition: .2s ease;
        }

        .chapter-card:hover .play-button {
            background: #48b985;
        }

        /* PESAN KOSONG */
        .empty-message {
            grid-column: 1 / -1;
            padding: 32px 16px;
            color: #64736b;
            text-align: center;
        }

        /* KARAKTER CEKDULU */
        .chapter-decoration {
            position: fixed;
            left: 0;
            bottom: -15px;
            z-index: 50;

            display: flex;
            width: 260px;
            height: 330px;
            align-items: flex-end;
            justify-content: center;

            overflow: visible;
            pointer-events: none;
        }

        .chapter-decoration img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center bottom;
            transform: scale(1.08);
            transform-origin: center bottom;
        }

        .character-shadow {
            position: absolute;
            left: 18%;
            bottom: 12px;
            width: 64%;
            height: 11px;

            border-radius: 50%;
            background: rgba(23, 37, 30, .25);
            filter: blur(6px);
        }

        /* DESKTOP */
        @media (min-width: 851px) {
            .chapter-container {
                max-width: 1120px;
                zoom: .8;
            }

            .chapter-decoration {
                width: 260px;
                height: 330px;
                zoom: 1;
            }
        }

        /* TABLET */
        @media (max-width: 850px) {
            .chapter-container {
                max-width: 720px;
            }

            .chapter-panel {
                padding: 20px;
            }

            .chapter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px 14px;
            }

            .chapter-card:last-child:nth-child(5) {
                grid-column: 2;
                width: 100%;
                max-width: 175px;
            }

            .chapter-decoration {
                width: 165px;
                height: 220px;
            }
        }

        /* HP */
        @media (max-width: 560px) {
            .chapter-page {
                padding: 17px 11px 30px;
                background-attachment: scroll;
            }

            .chapter-heading {
                margin: 24px 0 18px;
            }

            .chapter-heading h1 {
                font-size: 23px;
            }

            .chapter-heading p {
                max-width: 280px;
                margin: 0 auto;
                font-size: 12px;
                line-height: 1.5;
            }

            .chapter-panel {
                min-height: 0;
                padding: 14px 10px;
                border-radius: 16px;
            }

            .chapter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px 9px;
            }

            .chapter-card {
                padding: 6px;
                border-radius: 12px;
            }

            .chapter-image {
                aspect-ratio: 1 / .8;
                border-radius: 10px;
            }

            .chapter-icon-image {
                border-radius: 8px;
            }

            .chapter-number {
                top: 6px;
                left: 6px;
                width: 26px;
                height: 26px;
                font-size: 11px;
            }

            .lock-badge {
                top: 6px;
                right: 6px;
                width: 23px;
                height: 23px;
                font-size: 11px;
            }

            .chapter-icon {
                font-size: 39px;
            }

            .chapter-info {
                padding: 8px 1px 5px;
            }

            .chapter-name {
                min-height: 33px;
                font-size: 11px;
            }

            .chapter-count {
                font-size: 9px;
            }

            .play-button {
                padding: 8px 5px;
                font-size: 10px;
            }

            .chapter-card:last-child:nth-child(5) {
                grid-column: 1 / -1;
                width: 100%;
                max-width: 155px;
            }

            .back-button {
                padding: 10px 20px;
                font-size: 12px;
            }

            .chapter-decoration {
                width: 115px;
                height: 155px;
                bottom: -8px;
            }

            .chapter-decoration img {
                transform: scale(1.04);
            }

            .character-shadow {
                bottom: 5px;
                height: 6px;
            }
        }

        /* HP SANGAT KECIL */
        @media (max-width: 350px) {
            .chapter-grid {
                grid-template-columns: 1fr;
            }

            .chapter-card,
            .chapter-card:last-child:nth-child(5) {
                grid-column: auto;
                width: 100%;
                max-width: 185px;
                justify-self: center;
            }

            .back-button {
                padding: 9px 17px;
                font-size: 12px;
            }

            .chapter-decoration {
                width: 90px;
                height: 125px;
                bottom: -6px;
            }
        }
    </style>
</head>

<body>

<div class="chapter-page">

    <main class="chapter-container">

        <!-- TOMBOL KEMBALI -->
        <header class="chapter-top">
            <a href="{{ route('play.index') }}" class="back-button">
                &lt; Kembali
            </a>
        </header>

        <!-- JUDUL HALAMAN -->
        <section class="chapter-heading">
            <h1>Tingkatan {{ $category->name }}</h1>
            <p>
                Pilih tema dan mulai petualangan belajarmu!
            </p>
        </section>

        <!-- PANEL UTAMA -->
        <section class="chapter-panel">

            <div class="chapter-grid">

                @php
                    // Daftar gambar sesuai kategori dan tingkatan
                    $chapterImages = [

                        // KATEGORI GAMBAR
                        'gambar' => [
                            'hewan' => 'images/tingkatan/iconCat.png',
                            'manusia' => 'images/tingkatan/kakakaaa.png',
                            'alam' => 'images/tingkatan/alam.png',
                            'makanan-dan-benda' => 'images/tingkatan/pakan.png',
                            'bangunan-dan-tempat' => 'images/tingkatan/bangunan.png',
                        ],

                        // KATEGORI VIDEO
                        'video' => [
                            'hewan' => 'images/tingkatan/cogCat.png',
                            'manusia' => 'images/tingkatan/king.png',
                            'alam' => 'images/tingkatan/alam.png',
                            'transportasi' => 'images/tingkatan/trans.png',
                            'aktivitas-sehari-hari' => 'images/tingkatan/aktv.png',
                        ],

                        // KATEGORI SUARA
                        'suara' => [
                            'suara-hewan' => 'images/tingkatan/cogCat.png',
                            'suara-manusia' => 'images/tingkatan/king.png',
                            'musik-dan-instrumen' => 'images/tingkatan/suara-musik.png',
                            'suara-alam' => 'images/tingkatan/alam.png',
                            'suara-buatan-ai' => 'images/tingkatan/suara-ai.png',
                        ],
                    ];

                    // Ikon cadangan jika gambar tidak tersedia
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
                @endphp

                @forelse ($chapters as $chapter)

                    @php
                        // Mengambil gambar berdasarkan kategori dan slug tingkatan
                        $chapterImage = $chapterImages[$category->slug][$chapter->slug] ?? null;

                        // Memeriksa ketersediaan gambar
                        $chapterImageExists = $chapterImage &&
                            file_exists(public_path($chapterImage));

                        // Mengambil ikon cadangan
                        $icon = $chapterIcons[$chapter->slug] ?? '✨';
                    @endphp

                    <!-- KARTU TINGKATAN -->
                    @if ((int) $chapter->questions_count > 0)

                        <a
                            href="{{ route('play.instructions', [
                                'category' => $category->slug,
                                'chapter' => $chapter->id
                            ]) }}"
                            class="chapter-card"
                        >

                    @else

                        <div
                            class="chapter-card chapter-card-locked"
                            aria-disabled="true"
                            title="Materi ini belum tersedia"
                        >

                    @endif

                        <!-- GAMBAR TINGKATAN -->
                        <div class="chapter-image">

                            <span class="chapter-number">
                                {{ $chapter->chapter_number }}
                            </span>

                            @if ($chapterImageExists)

                                <img
                                    src="{{ asset($chapterImage) }}"
                                    alt="Ikon {{ $chapter->name }}"
                                    class="chapter-icon-image"
                                >

                            @else

                                <span class="chapter-icon">
                                    {{ $icon }}
                                </span>

                            @endif

                            @if ((int) $chapter->questions_count === 0)
                                <span class="lock-badge" aria-label="Terkunci">
                                    🔒
                                </span>
                            @endif

                        </div>

                        <!-- NAMA DAN JUMLAH SOAL -->
                        <div class="chapter-info">

                            <span class="chapter-name">
                                {{ $chapter->name }}
                            </span>

                            <span class="chapter-count">
                                {{ $chapter->questions_count }} soal tersedia
                            </span>

                        </div>

                        <!-- TOMBOL BERMAIN -->
                        @if ((int) $chapter->questions_count > 0)

                            <span class="play-button">
                                Bermain
                            </span>

                        @else

                            <span class="play-button" aria-hidden="true">
                                🔒 Segera Hadir
                            </span>

                        @endif

                    @if ((int) $chapter->questions_count > 0)
                        </a>
                    @else
                        </div>
                    @endif

                @empty

                    <div class="empty-message">
                        <h3>Belum Ada Tingkatan</h3>
                        <p>Materi untuk kategori ini belum tersedia.</p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>

</div>

<!-- KARAKTER CEKDULU -->
<div class="chapter-decoration">

    <div class="character-shadow"></div>

    <img
        src="{{ asset('images/tingkatan/2j.png') }}"
        alt="Karakter CekDulu"
    >

</div>

</body>
</html>
