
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

        .chapter-page {
            min-height: 100vh;
            padding: 30px 24px 55px;
            background-color: #83efbf;
            background-image:
                repeating-linear-gradient(
                    110deg,
                    transparent 0 95px,
                    rgba(40, 130, 90, .06) 96px 98px
                ),
                repeating-linear-gradient(
                    20deg,
                    transparent 0 110px,
                    rgba(40, 130, 90, .05) 111px 113px
                );
        }

        .chapter-container {
            width: 100%;
            max-width: 1080px;
            margin: auto;
        }

        /* Header */
        .chapter-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 23px;
            border: 2px solid #17251e;
            border-radius: 12px;
            color: #17251e;
            background: transparent;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .back-button:hover {
            background: white;
            transform: translateY(-2px);
        }

        .brand-label {
            padding: 8px 14px;
            border-radius: 30px;
            background: rgba(255,255,255,.65);
            color: #28734c;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* Judul */
        .chapter-heading {
            margin: 37px 0 28px;
            text-align: center;
        }

        .chapter-heading h1 {
            margin: 0 0 9px;
            color: #17251e;
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 800;
        }

        .chapter-heading p {
            margin: 0;
            color: #355c47;
            font-size: 14px;
        }

        /* Panel utama */
        .chapter-panel {
            min-height: 440px;
            padding: 35px;
            border: 2px solid #17251e;
            border-radius: 22px;
            background: rgba(255,255,255,.96);
            box-shadow: 7px 7px 0 rgba(23,37,30,.15);
        }

        /* Grid kartu */
        .chapter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 30px 25px;
        }

        /* Kartu chapter */
        .chapter-card {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            min-width: 0;
            padding: 10px;
            border: 1.5px solid #dce9e1;
            border-radius: 17px;
            background: white;
            color: #17251e;
            text-decoration: none;
            transition: .2s ease;
        }

        .chapter-card:hover {
            border-color: #48b985;
            transform: translateY(-5px);
            box-shadow: 0 7px 18px rgba(40,130,90,.12);
        }

        /* Tampilan chapter yang masih dikunci */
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

        .chapter-card-locked .chapter-icon {
            filter: grayscale(1);
            opacity: .48;
        }

        .chapter-card-locked:hover .chapter-icon {
            transform: none;
        }

        .lock-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            width: 29px;
            height: 29px;
            align-items: center;
            justify-content: center;
            border: 1px solid #d8e0db;
            border-radius: 50%;
            background: white;
            font-size: 14px;
        }

        .chapter-card-locked .play-button {
            background: #e8eeea;
            color: #77827b;
        }

        .chapter-card-locked:hover .play-button {
            background: #e8eeea;
        }

        /* Kotak thumbnail */
        .chapter-image {
            position: relative;
            display: flex;
            width: 100%;
            aspect-ratio: 1 / .85;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1.5px solid #222;
            border-radius: 13px;
            background: #e9fbf1;
        }

        .chapter-icon {
            font-size: 48px;
            transition: .2s;
        }

        .chapter-card:hover .chapter-icon {
            transform: scale(1.1);
        }

        .chapter-number {
            position: absolute;
            top: 8px;
            left: 8px;
            display: flex;
            width: 26px;
            height: 26px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: white;
            border: 1px solid #222;
            font-size: 11px;
            font-weight: 800;
        }

        /* Informasi chapter */
        .chapter-info {
            flex: 1;
            padding: 11px 2px 7px;
            text-align: center;
        }

        .chapter-name {
            display: block;
            min-height: 38px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .chapter-count {
            display: block;
            margin-top: 4px;
            color: #718078;
            font-size: 11px;
        }

        /* Tombol bermain */
        .play-button {
            display: block;
            width: 100%;
            margin-top: 5px;
            padding: 11px 8px;
            border-radius: 10px;
            background: #69cfa1;
            color: #17251e;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
            transition: .2s;
        }

        .chapter-card:hover .play-button {
            background: #48b985;
        }

        /* Posisikan chapter kelima di tengah */
        .chapter-card:last-child:nth-child(5) {
            grid-column: 2 / span 2;
            justify-self: center;
            width: 190px;
        }

        /* Kosong */
        .empty-message {
            grid-column: 1 / -1;
            padding: 40px 20px;
            text-align: center;
            color: #64736b;
        }

        /* Tablet */
        @media (max-width: 850px) {
            .chapter-panel {
                padding: 25px;
            }

            .chapter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 25px 18px;
            }

            .chapter-card:last-child:nth-child(5) {
                grid-column: 2;
                width: 100%;
                max-width: 190px;
            }
        }

        /* HP */
        @media (max-width: 560px) {
            .chapter-page {
                padding: 20px 13px 35px;
            }

            .chapter-heading {
                margin: 30px 0 22px;
            }

            .chapter-heading p {
                max-width: 280px;
                margin: auto;
                line-height: 1.6;
            }

            .chapter-panel {
                min-height: 350px;
                padding: 18px 12px;
                border-radius: 17px;
            }

            .chapter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px 11px;
            }

            .chapter-card {
                padding: 7px;
                border-radius: 13px;
            }

            .chapter-icon {
                font-size: 39px;
            }

            .chapter-number {
                width: 23px;
                height: 23px;
            }

            .chapter-name {
                font-size: 12px;
            }

            .chapter-count {
                font-size: 10px;
            }

            .play-button {
                padding: 10px 5px;
                font-size: 11px;
            }

            .chapter-card:last-child:nth-child(5) {
                grid-column: 1 / -1;
                width: 100%;
                max-width: 170px;
            }
        }

        @media (max-width: 350px) {
            .brand-label {
                display: none;
            }

            .chapter-grid {
                grid-template-columns: 1fr;
            }

            .chapter-card,
            .chapter-card:last-child:nth-child(5) {
                grid-column: auto;
                width: 100%;
                max-width: 190px;
                justify-self: center;
            }
        }
    </style>
</head>

<body>

<div class="chapter-page">

    <main class="chapter-container">

        <header class="chapter-top">

            <a href="{{ route('play.index') }}" class="back-button">
                &lt; Kembali
            </a>

            <span class="brand-label">
                CEKDULU
            </span>

        </header>

        <section class="chapter-heading">

            <h1>Tingkatan {{ $category->name }}</h1>

            <p>
                Pilih tema dan mulai petualangan belajarmu!
            </p>

        </section>

        <section class="chapter-panel">

            <div class="chapter-grid">

                @forelse ($chapters as $chapter)

                    @php
                        $chapterIcons = [
                            'hewan' => '🐾',
                            'manusia' => '👥',
                            'alam' => '🌿',
                            'pemandangan' => '🏞️',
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

                        $icon = $chapterIcons[$chapter->slug] ?? '✨';
                    @endphp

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

                        <div class="chapter-image">

                            <span class="chapter-number">
                                {{ $chapter->chapter_number }}
                            </span>

                            <span class="chapter-icon">
                                {{ $icon }}
                            </span>

                            @if ((int) $chapter->questions_count === 0)
                                <span class="lock-badge" aria-label="Terkunci">
                                    🔒
                                </span>
                            @endif

                        </div>

                        <div class="chapter-info">

                            <span class="chapter-name">
                                {{ $chapter->name }}
                            </span>

                            <span class="chapter-count">
                                {{ $chapter->questions_count }} soal tersedia
                            </span>

                        </div>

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
                        <h3>Belum Ada Chapter</h3>
                        <p>Chapter untuk kategori ini belum tersedia.</p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>

</div>

</body>
</html>
