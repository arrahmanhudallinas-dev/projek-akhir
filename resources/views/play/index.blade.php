<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Kuis - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        .play-page {
            min-height: 100vh;
            padding: 35px 25px 60px;
            background-color: #83efbf;
            background-image:
                repeating-linear-gradient(
                    110deg,
                    transparent 0 95px,
                    rgba(40, 130, 90, 0.07) 96px 98px
                ),
                repeating-linear-gradient(
                    20deg,
                    transparent 0 110px,
                    rgba(40, 130, 90, 0.06) 111px 113px
                );
        }

        .play-container {
            width: 100%;
            max-width: 950px;
            margin: auto;
        }

        /* Tombol kembali */
        .back-button {
            display: inline-block;
            padding: 10px 30px;
            border: 2px solid #111;
            border-radius: 12px;
            color: #111;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: 0.2s;
        }

        .back-button:hover {
            background: white;
            transform: translateY(-2px);
        }

        /* Judul */
        .play-heading {
            margin: 42px 0 38px;
            text-align: center;
        }

        .play-heading h1 {
            margin: 0;
            color: #111;
            font-size: 28px;
            font-weight: 800;
        }

        .play-heading p {
            margin-top: 9px;
            color: #263d32;
            font-size: 14px;
        }

        /* Kartu kategori */
        .play-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
        }

        .play-card {
            display: flex;
            flex-direction: column;
            min-height: 245px;
            padding: 18px 13px 13px;
            border: 2px solid #111;
            border-radius: 14px;
            background: white;
            box-shadow: 5px 5px 0 #111;
            color: #111;
            text-align: center;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .play-card:hover {
            transform: translateY(-5px);
            box-shadow: 7px 8px 0 #111;
        }

        .play-card h2 {
            margin: 0 0 10px;
            font-size: 21px;
            font-weight: 800;
        }

        .play-card .description {
            min-height: 45px;
            margin: 0;
            font-size: 13px;
            line-height: 1.5;
        }

        .play-card .chapter-count {
            margin-top: auto;
            padding-top: 14px;
            color: #347b58;
            font-size: 12px;
            font-weight: 700;
        }

        .play-button {
            display: block;
            margin-top: 13px;
            padding: 11px 8px;
            border-radius: 10px;
            background: #69cfa1;
            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .play-card:hover .play-button {
            background: #48b985;
        }

        .empty-message {
            grid-column: 1 / -1;
            padding: 25px;
            border: 2px solid #111;
            border-radius: 14px;
            background: white;
            text-align: center;
        }

        /* Tablet */
        @media (max-width: 750px) {
            .play-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }
        }

        /* HP */
        @media (max-width: 520px) {
            .play-page {
                padding: 25px 18px 40px;
            }

            .play-heading {
                margin: 38px 0 27px;
            }

            .play-heading h1 {
                font-size: 24px;
            }

            .play-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                max-width: 340px;
                margin: auto;
            }

            .play-card {
                min-height: 220px;
            }
        }
    </style>
</head>

<body>

<div class="play-page">
    <main class="play-container">

        <a href="{{ route('home') }}" class="back-button">
            &lt; Kembali
        </a>

        <header class="play-heading">
            <h1>Pilih Kategori Kuis</h1>
            <p>
                Yuk, pilih materi yang ingin kamu mainkan!
            </p>
        </header>

        <section class="play-grid">

            @forelse ($categories as $category)

                @php
                    $icons = [
                        'gambar' => '🖼️',
                        'video' => '🎬',
                        'suara' => '📢',
                    ];

                    $descriptions = [
                        'gambar' => 'Gambar AI dan gambar asli',
                        'video' => 'Video AI dan video asli',
                        'suara' => 'Suara AI dan suara asli',
                    ];

                    $icon = $icons[$category->slug] ?? '✨';

                    $description = $descriptions[$category->slug]
                        ?? $category->description;
                @endphp

                <a
                    href="{{ route('play.chapters', [
                        'category' => $category->slug
                    ]) }}"
                    class="play-card"
                >

                    <h2>
                        {{ $icon }}
                        {{ $category->name }}
                    </h2>

                    <p class="description">
                        {{ $description }}
                    </p>

                    <span class="chapter-count">
                        {{ $category->chapters_count }} Chapter tersedia
                    </span>

                    <span class="play-button">
                        Mulai Bermain
                    </span>

                </a>

            @empty

                <div class="empty-message">
                    Belum ada kategori kuis tersedia.
                </div>

            @endforelse

        </section>

    </main>
</div>

</body>
</html>