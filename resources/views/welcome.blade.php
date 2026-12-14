
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CekDulu - Sebelum Kamu Percaya!</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Menghubungkan JavaScript untuk kuis singkat -->
    <script src="{{ asset('js/quiz.js') }}" defer></script>
</head>

<body class="cekdulu-home">

    <!-- NAVBAR -->
    <header class="cd-navbar">

        <!-- Logo CekDulu -->
        <a href="#beranda" class="cd-logo" aria-label="CekDulu - Beranda">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo CekDulu"
                class="cd-logo-image"
            >
        </a>

        <!-- Menu navigasi -->
        <nav class="cd-nav-menu">
            <a href="#materi-pengenalan">Materi</a>
            @auth
                @if (Auth::user()->role === 'player')
                    <a href="{{ route('play.index') }}">Play</a>
                @endif
            @endauth
            <a href="#kuis">Simulasi</a>
            <a href="#kontak">Kontak</a>
        </nav>

                
        <!-- Tombol navigasi berdasarkan status login -->
        <div class="cd-nav-buttons">

            @auth

                <!-- Menampilkan identitas pengguna -->
                <span class="cd-user-name">
                    @if (Auth::user()->role === 'admin')
                        Admin
                    @else
                         {{ Auth::user()->name }}
                    @endif
                </span>

                <!-- Tombol Play -->
                @if (Auth::user()->role === 'player')
                    <a href="{{ route('play.index') }}" class="cd-btn-register">
                        Play
                    </a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="cd-btn-register">
                        Dashboard
                    </a>
                @endif

                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cd-btn-login">
                        Logout
                    </button>
                </form>

            @else

                <!-- Jika belum login -->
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

        <!-- BAGIAN BERANDA -->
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

                <!-- Tombol utama halaman -->
                <div class="cd-hero-buttons">

                    <a href="{{ route('play.index') }}" class="cd-btn-primary">
                        Mulai Bermain
                    </a>

                    <a href="#kuis" class="cd-btn-secondary">
                        Coba Kuis Singkat
                    </a>

                </div>

            </div>

            <!-- Gambar ilustrasi beranda -->
            <div class="cd-hero-image">

                <img
                    src="{{ asset('images/hero-keluarga.png') }}"
                    alt="Ilustrasi keluarga belajar mengenali informasi AI"
                >

            </div>

        </section>


        <!-- BAGIAN PENGENALAN MATERI -->
        <section id="materi-pengenalan" class="cd-intro">

            <!-- Ilustrasi karakter dengan card -->
            <div class="cd-intro-image">

                <img
                    src="{{ asset('images/iconLogoA.png') }}"
                    alt="Ilustrasi karakter CekDulu"
                >

            </div>


            <!-- Penjelasan mengenai kecerdasan buatan -->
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

                <!-- Tombol untuk mencoba kemampuan -->
                <a href="#kuis" class="cd-btn-primary">
                    Coba kemampuanmu
                </a>

            </div>

        </section>


        <!-- BAGIAN KUIS SINGKAT -->
        <section id="kuis" class="quiz-section cd-quickquiz">

            <div class="quiz-heading">

                <span class="subtitle">UJI PENGETAHUANMU</span>

                <h2>Manakah Gambar yang Merupakan Hasil AI?</h2>

                <p>
                    Coba tebak gambar mana yang dibuat menggunakan
                    kecerdasan buatan.
                </p>

                <!-- Menampilkan urutan soal -->
                <p id="quiz-counter">Latihan 1 dari 3</p>

            </div>


            <!-- Pilihan gambar untuk kuis -->
            <div class="quiz-content">

                <!-- Gambar pilihan kiri -->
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
                        data-answer="left"
                    >
                        GAMBAR INI ADALAH AI
                    </button>

                </div>


                <!-- Gambar pilihan kanan -->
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
                        data-answer="right"
                    >
                        GAMBAR INI ADALAH AI
                    </button>

                </div>

            </div>


            <!-- Menampilkan penjelasan jawaban -->
            <div id="quiz-feedback" class="quiz-feedback" hidden>

                <h3 id="feedback-title"></h3>

                <p id="feedback-description"></p>

                <button
                    type="button"
                    id="next-question"
                    class="btn btn-primary"
                >
                    Soal Berikutnya
                </button>

            </div>


            <!-- Menampilkan hasil akhir kuis -->
            <div id="quiz-result" class="quiz-result" hidden>

                <h2>Tes Selesai!</h2>

                <p id="final-score"></p>

                <button
                    type="button"
                    id="restart-quiz"
                    class="btn btn-primary"
                >
                    Ulangi Tes
                </button>

            </div>

        </section>


        <!-- BAGIAN KONTAK -->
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

        <img
            src="{{ asset('images/Logo.png') }}"
            alt="Logo CekDulu"
            class="cd-footer-logo"
        >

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
