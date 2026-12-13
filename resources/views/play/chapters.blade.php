<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chapter {{ $category->name }} - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .chapter-page {
            min-height: 100vh;
            padding: 25px 18px 50px;
            background: #f4fff9;
            font-family: 'Poppins', sans-serif;
        }

        .chapter-container {
            width: 100%;
            max-width: 900px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #222;
            font-weight: 600;
            text-decoration: none;
        }

        .chapter-heading {
            margin-bottom: 28px;
            text-align: center;
        }

        .category-icon {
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

        .chapter-heading h1 {
            margin-bottom: 10px;
            color: #17251e;
            font-size: clamp(25px, 5vw, 34px);
        }

        .chapter-heading p {
            color: #64736b;
            font-size: 15px;
            line-height: 1.7;
        }

        .chapter-summary {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
            padding: 15px;
            border: 2px solid #202020;
            border-radius: 14px;
            background: white;
            box-shadow: 3px 3px 0 #202020;
        }

        .chapter-summary strong {
            color: #28734c;
        }

        .chapter-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .chapter-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            border: 2px solid #202020;
            border-radius: 17px;
            background: white;
            box-shadow: 4px 4px 0 #202020;
        }

        .chapter-number {
            display: flex;
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #83efbf;
            color: #17251e;
            font-size: 19px;
            font-weight: 800;
        }

        .chapter-info {
            flex: 1;
            min-width: 0;
        }

        .chapter-info h2 {
            margin-bottom: 5px;
            color: #17251e;
            font-size: 17px;
        }

        .chapter-info p {
            margin-bottom: 7px;
            color: #68736d;
            font-size: 13px;
            line-height: 1.5;
        }

        .chapter-info small {
            color: #347b58;
            font-weight: 600;
        }

        .chapter-empty {
            padding: 25px;
            border-radius: 15px;
            background: white;
            color: #64736b;
            text-align: center;
        }

        @media (min-width: 650px) {
            .chapter-page {
                padding: 40px 25px 60px;
            }

            .chapter-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="chapter-page">
    <main class="chapter-container">

        <a href="{{ route('play.index') }}" class="back-link">
            ← Kembali ke Kategori
        </a>

        <header class="chapter-heading">

            <div class="category-icon">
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

            <h1>Chapter {{ $category->name }}</h1>

            <p>
                {{ $category->description }}
                Pilih chapter yang ingin kamu pelajari!
            </p>

        </header>

        <div class="chapter-summary">
            <span>Total Chapter</span>
            <strong>{{ $chapters->count() }} Chapter</strong>
        </div>

        <section class="chapter-list">

            @forelse ($chapters as $chapter)

                <article class="chapter-card">

                    <div class="chapter-number">
                        {{ $chapter->chapter_number }}
                    </div>

                    <div class="chapter-info">

                        <h2>{{ $chapter->name }}</h2>

                        <p>
                            {{ $chapter->description }}
                        </p>

                        <small>
                            {{ $chapter->questions_count }} Soal tersedia
                        </small>

                    </div>

                </article>

            @empty

                <div class="chapter-empty">
                    Belum ada chapter yang tersedia.
                </div>

            @endforelse

        </section>

    </main>
</div>

</body>
</html>