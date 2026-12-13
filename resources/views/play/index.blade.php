<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Play - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .play-page {
            min-height: 100vh;
            padding: 25px 18px 50px;
            background: #f4fff9;
            font-family: 'Poppins', sans-serif;
        }

        .play-container {
            width: 100%;
            max-width: 1000px;
            margin: auto;
        }

        .play-back {
            display: inline-block;
            margin-bottom: 30px;
            color: #222;
            font-weight: 600;
            text-decoration: none;
        }

        .play-heading {
            margin-bottom: 30px;
            text-align: center;
        }

        .play-heading h1 {
            margin-bottom: 10px;
            color: #17251e;
            font-size: clamp(25px, 5vw, 36px);
        }

        .play-heading p {
            color: #64736b;
            font-size: 15px;
            line-height: 1.7;
        }

        .play-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .play-card {
            padding: 25px;
            border: 2px solid #202020;
            border-radius: 20px;
            background: white;
            box-shadow: 5px 5px 0 #202020;
            text-decoration: none;
            color: #202020;
            transition: 0.2s ease;
        }

        .play-card:hover {
            transform: translateY(-4px);
            box-shadow: 7px 7px 0 #202020;
        }

        .play-icon {
            display: flex;
            width: 65px;
            height: 65px;
            margin-bottom: 18px;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: #d9fbe9;
            font-size: 32px;
        }

        .play-card h2 {
            margin-bottom: 8px;
            font-size: 22px;
        }

        .play-card p {
            min-height: 48px;
            margin-bottom: 18px;
            color: #68736d;
            font-size: 14px;
            line-height: 1.6;
        }

        .play-card small {
            display: inline-block;
            margin-bottom: 15px;
            color: #347b58;
            font-weight: 600;
        }

        .play-button {
            display: block;
            padding: 12px;
            border-radius: 12px;
            background: #83efbf;
            color: #17251e;
            text-align: center;
            font-weight: 700;
        }

        .play-empty {
            padding: 25px;
            border-radius: 15px;
            background: white;
            text-align: center;
            color: #64736b;
        }

        @media (min-width: 650px) {
            .play-page {
                padding: 40px 25px 60px;
            }

            .play-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 900px) {
            .play-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="play-page">
    <main class="play-container">

        <a href="{{ route('home') }}" class="play-back">
            ← Kembali ke Beranda
        </a>

        <header class="play-heading">
            <h1>Yuk, Mulai Bermain!</h1>
            <p>
                Pilih kategori kuis dan uji kemampuanmu
                dalam membedakan konten asli dengan buatan AI.
            </p>
        </header>

        <section class="play-grid">

            @forelse ($categories as $category)

                @php
                    $icons = [
                        'gambar' => '🖼️',
                        'video' => '🎬',
                        'suara' => '🎧',
                    ];

                    $icon = $icons[$category->slug] ?? '✨';
                @endphp

                <a
                    href="{{ route('play.chapters', ['category' => $category->slug]) }}"
                    class="play-card"
                >
                    <div class="play-icon">
                        {{ $icon }}
                    </div>

                    <h2>{{ $category->name }}</h2>

                    <p>
                        {{ $category->description }}
                    </p>

                    <small>
                        {{ $category->chapters_count }} Chapter tersedia
                    </small>

                    <span class="play-button">
                        Pilih Kategori →
                    </span>
                </a>

            @empty

                <div class="play-empty">
                    Belum ada kategori kuis yang tersedia.
                </div>

            @endforelse

        </section>

    </main>
</div>

</body>
</html>