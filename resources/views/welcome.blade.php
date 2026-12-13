
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CekDulu - Sebelum Kamu Percaya!</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* ==========================================
           [UBAHAN DEMO 1] BACKGROUND LANDING PAGE

           Menggunakan gambar latarPutih.png
           yang disimpan di public/images.

           Cover    = gambar memenuhi area halaman.
           Center   = gambar berada di tengah.
           No-repeat = gambar tidak diulang.
           Fixed    = gambar tetap saat halaman discroll.
        ========================================== */

        html {
            background-color: #ffffff;
        }

        body.cekdulu-home {
            background-color: #ffffff !important;
            background-image: url("{{ asset('images/LatarPutih.png') }}") !important;
            background-size: cover !important;
            background-position: center top !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed !important;
        }

        /* Membuat section transparan agar background terlihat */
        .cd-navbar,
        .cd-hero,
        .cd-intro,
        .cd-quickquiz,
        .cd-contact,
        .cd-footer {
            background: transparent !important;
        }

        /* Menjaga area gambar kuis tetap terlihat */
        .cd-quickquiz .quiz-image {
            background-color: #f1f1f1;
        }

    </style>

    <script src="{{ asset('js/quiz.js') }}" defer></script>
</head>

<body class="cekdulu-home">

    <!-- ==========================================
         NAVBAR / MENU NAVIGASI
    ========================================== -->

    <header class="cd-navbar">

        <!-- Logo CekDulu -->
        <a href="#beranda" class="cd-logo">
            <span class="cd-logo-icon">C</span>
            <span>Cek<span>Dulu</span></span>
        </a>

        <!-- Menu navigasi -->
        <nav class="cd-nav-menu">
            <a href="#materi-pengenalan">Materi</a>
            <a href="{{ route('play.index') }}">Kuis</a>
            <a href="#kuis">Simulasi</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <!-- Tombol daftar dan masuk -->
        <div class="cd-nav-buttons">

            <a href="{{ route('register') }}" class="cd-btn-register">
                Daftar
            </a>

            <a href="{{ route('login') }}" class="cd-btn-login">
                Masuk
            </a>

        </div>

    </header>


    <main>

        <!-- ==========================================
             BAGIAN 1: BERANDA / HERO
        ========================================== -->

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

                <!-- Tombol utama pada halaman beranda -->
                <div class="cd-hero-buttons">

                    <a href="{{ route('play.index') }}" class="cd-btn-primary">
                        Mulai Bermain
                    </a>

                    <a href="#kuis" class="cd-btn-secondary">
                        Coba Kuis Singkat
                    </a>

                </div>

            </div>


            <!-- Ilustrasi hero -->
            <div class="cd-hero-image">

                <img
                    src="{{ asset('images/hero-keluarga.png') }}"
                    alt="Ilustrasi keluarga belajar mengenali informasi AI"
                >

            </div>

        </section>



        <!-- ==========================================
             BAGIAN 2: PENGENALAN MATERI
        ========================================== -->

        <section id="materi-pengenalan" class="cd-intro">

            <!-- Gambar ilustrasi materi -->
            <div class="cd-intro-image">

                <img
                    src="{{ asset('images/ilustrasi-cekdulu.png') }}"
                    alt="Ilustrasi kecerdasan buatan"
                >

            </div>


            <!-- Penjelasan materi AI -->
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



        <!-- ==========================================
             BAGIAN 3: KUIS SINGKAT

             Kuis ini tetap dipertahankan.
             Interaksi menggunakan file js/quiz.js.
             Terdapat 3 soal latihan.
        ========================================== -->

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


            <!-- ======================================
                 AREA PILIHAN GAMBAR
            ======================================= -->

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



            <!-- ======================================
                 UMPAN BALIK JAWABAN
            ======================================= -->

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



            <!-- ======================================
                 HASIL AKHIR KUIS
            ======================================= -->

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



        <!-- ==========================================
             BAGIAN 4: KONTAK
        ========================================== -->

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



    <!-- ==========================================
         FOOTER
    ========================================== -->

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
