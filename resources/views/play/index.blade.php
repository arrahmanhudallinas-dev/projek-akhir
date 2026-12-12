
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Play - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/play.css') }}">
</head>

<body class="play-page">

    <main class="play-container">

        <!-- TOMBOL KEMBALI -->
        <a href="{{ route('home') }}" class="back-button">
            <span>&lt;</span> Kembali
        </a>

        <!-- JUDUL HALAMAN -->
        <header class="play-heading">
            <span class="play-subtitle">SAATNYA BERLATIH</span>

            <h1>Pilih Kategori Kuis</h1>

            <p>
                Pilih jenis media yang ingin kamu latih.
                Kenali perbedaan konten AI dan konten asli!
            </p>
        </header>

        <!-- DAFTAR KATEGORI -->
        <section class="play-grid">

            <!-- KUIS VIDEO -->
            <a href="{{ url('/play/video') }}" class="play-card">

                <div class="play-icon">🎬</div>

                <h2>Video AI</h2>

                <p>
                    Kenali perbedaan video asli
                    dan video hasil kecerdasan buatan.
                </p>

                <span class="chapter-info">
                    5 Chapter · 50 Soal
                </span>

                <span class="play-button">
                    Mulai Bermain
                </span>

            </a>

            <!-- KUIS GAMBAR -->
            <a href="{{ url('/play/gambar') }}" class="play-card">

                <div class="play-icon">🖼️</div>

                <h2>Gambar</h2>

                <p>
                    Kenali gambar AI melalui tema
                    hewan, manusia, alam, dan lainnya.
                </p>

                <span class="chapter-info">
                    5 Chapter · 50 Soal
                </span>

                <span class="play-button">
                    Mulai Bermain
                </span>

            </a>

            <!-- KUIS SUARA -->
            <a href="{{ url('/play/suara') }}" class="play-card">

                <div class="play-icon">📢</div>

                <h2>Suara</h2>

                <p>
                    Latih kemampuan membedakan
                    suara asli dan suara buatan AI.
                </p>

                <span class="chapter-info">
                    5 Chapter · 50 Soal
                </span>

                <span class="play-button">
                    Mulai Bermain
                </span>

            </a>

        </section>

        <!-- INFORMASI -->
        <footer class="play-footer">
            <p>
                Selesaikan setiap chapter dan tingkatkan
                kemampuanmu bersama CekDulu.
            </p>
        </footer>

    </main>

</body>
</html>
