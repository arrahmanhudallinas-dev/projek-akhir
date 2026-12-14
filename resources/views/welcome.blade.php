<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CekDulu - Sebelum Kamu Percaya!</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/quiz.js') }}" defer></script>
</head>

<body class="cekdulu-home">

    <!-- NAVBAR -->
    <header class="cd-navbar">

        <a href="#beranda" class="cd-logo">
            <span class="cd-logo-icon">C</span>
            <span>Cek<span>Dulu</span></span>
        </a>

        <nav class="cd-nav-menu">
            <a href="#materi-pengenalan">Materi</a>
            <a href="{{ route('play.index') }}">Kuis</a>
            <a href="#kuis">Simulasi</a>
            <a href="#kontak">Kontak</a>
        </nav>

       
        <div class="cd-nav-buttons">

            @auth

                <div class="cd-user-info">

                    <span class="cd-user-name">
                        Halo, {{ auth()->user()->name }}
                    </span>

                    @if(auth()->user()->role === 'admin')
                        <span class="cd-role-badge admin-badge">
                            ADMIN
                        </span>
                    @else
                        <span class="cd-role-badge player-badge">
                            PLAYER
                        </span>
                    @endif

                </div>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                    class="cd-account-button">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('play.index') }}"
                    class="cd-account-button">
                        Play
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cd-logout-button">
                        Keluar
                    </button>
                </form>

            @else

                <a href="{{ route('register') }}" class="cd-btn-register">
                    Daftar
                </a>

                <a href="{{ route('login') }}" class="cd-btn-login">
                    Masuk
                </a>

            @endauth

        </div>


    </header>


    <main>

        <!-- ===================================
             BAGIAN 1: BERANDA / HERO
        ==================================== -->

        <section id="beranda" class="cd-hero">

            <div class="cd-hero-content">

                <h1>
                    <span class="cd-title-highlight">CekDulu</span>
                    Sebelum Kamu Percaya!
                </h1>

                <p>
                    Di era teknologi AI, gambar dan video semakin sulit
                    dibedakan dari kenyataan. Yuk, kenali perbedaan konten
                    buatan AI dan foto asli agar tidak mudah tertipu
                    informasi palsu.
                </p>

                <div class="cd-hero-buttons">

                    <a href="{{ route('play.index') }}" class="cd-btn-primary">
                        Mulai Bermain
                    </a>

                    <a href="#kuis" class="cd-btn-secondary">
                        Coba Kuis Singkat
                    </a>

                </div>

            </div>


            <div class="cd-hero-image">

                <img
                    src="{{ asset('images/hero-keluarga.png') }}"
                    alt="Ilustrasi keluarga belajar mengenali informasi AI"
                >

            </div>

        </section>



        <!-- ===================================
             BAGIAN 2: PENGENALAN MATERI
        ==================================== -->

        <section id="materi-pengenalan" class="cd-intro">

            <div class="cd-intro-image">

                <img
                    src="{{ asset('images/ilustrasi-cekdulu.png') }}"
                    alt="Ilustrasi kecerdasan buatan"
                >

            </div>


            <div class="cd-intro-content">

                <h2>Apa Itu Kecerdasan Buatan?</h2>

                <p>
                    Kecerdasan Buatan atau Artificial Intelligence (AI)
                    adalah teknologi yang memungkinkan komputer meniru
                    kemampuan manusia, seperti berpikir, mengenali gambar,
                    memahami bahasa, hingga menciptakan gambar dan video.
                </p>

                <p>
                    Saat ini, AI semakin berkembang dan mampu menghasilkan
                    gambar maupun video yang terlihat sangat nyata.
                    Sayangnya, tidak semua orang memahami teknologi ini.
                    Akibatnya, banyak orang, khususnya yang belum terbiasa
                    dengan perkembangan teknologi digital, berisiko tertipu
                    oleh konten buatan AI yang dianggap sebagai kejadian nyata.
                </p>

                <a href="#kuis" class="cd-intro-link">
                    Coba kemampuanmu →
                </a>

            </div>

        </section>



        <!-- ===================================
             BAGIAN 3: KUIS PERCOBAAN LAMA
             Tetap menggunakan quiz.js
        ==================================== -->

        <section id="kuis" class="quiz-section cd-quickquiz">

            <div class="quiz-heading">

                <span class="subtitle">UJI PENGETAHUANMU</span>

                <h2>Manakah Gambar yang Merupakan Hasil AI?</h2>

                <p>
                    Coba tebak gambar mana yang dibuat menggunakan
                    kecerdasan buatan.
                </p>

                <p id="quiz-counter">Latihan 1 dari 3</p>

            </div>


            <!-- AREA PILIHAN GAMBAR -->
            <div class="quiz-content">

                <!-- GAMBAR KIRI -->
                <div class="quiz-item">

                    <div class="quiz-image">

                        <img
                            id="image-left"
                            src="{{ asset('images/kuis/soal1a.avif') }}"
                            alt="Gambar pilihan A"
                        >

                    </div>

                    <button
                        type="button"
                        class="quiz-answer"
                        data-answer="left">
                        GAMBAR INI ADALAH AI
                    </button>

                </div>


                <!-- GAMBAR KANAN -->
                <div class="quiz-item">

                    <div class="quiz-image">

                        <img
                            id="image-right"
                            src="{{ asset('images/kuis/soal1b.png') }}"
                            alt="Gambar pilihan B"
                        >

                    </div>

                    <button
                        type="button"
                        class="quiz-answer"
                        data-answer="right">
                        GAMBAR INI ADALAH AI
                    </button>

                </div>

            </div>


            <!-- UMPAN BALIK JAWABAN -->
            <div id="quiz-feedback" class="quiz-feedback" hidden>

                <h3 id="feedback-title"></h3>

                <p id="feedback-description"></p>

                <button
                    type="button"
                    id="next-question"
                    class="btn btn-primary">
                    Soal Berikutnya
                </button>

            </div>


            <!-- HASIL AKHIR -->
            <div id="quiz-result" class="quiz-result" hidden>

                <h2>Tes Selesai!</h2>

                <p id="final-score"></p>

                <button
                    type="button"
                    id="restart-quiz"
                    class="btn btn-primary">
                    Ulangi Tes
                </button>

            </div>

        </section>



        <!-- ===================================
             BAGIAN 4: KONTAK
        ==================================== -->

        <section id="kontak" class="cd-contact">

            <span class="subtitle">HUBUNGI KAMI</span>

            <h2>Belajar Mengenali AI Bersama CekDulu</h2>

            <p>
                Mari tingkatkan pemahaman mengenai kecerdasan buatan
                agar lebih bijak dalam menerima informasi digital.
            </p>

            <a href="#beranda" class="cd-btn-primary">
                Kembali ke Atas
            </a>

        </section>

    </main>



    <!-- FOOTER -->
    <footer class="cd-footer">

        <h3>Cek<span>Dulu</span></h3>

        <p>
            Media pembelajaran untuk mengenali konten
            hasil kecerdasan buatan.
        </p>

        <small>
            &copy; 2026 CekDulu. All Rights Reserved.
        </small>

    </footer>

</body>
</html>
