<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CekDulu - Belajar Mengenali Gambar AI</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/quiz.js') }}" defer></script>
</head>

<body>

    <!-- ================= HEADER / NAVBAR ================= -->
    <header class="navbar">
        <a href="#beranda" class="logo">
            <span class="logo-icon">C</span>
            <span>Cek<span class="text-green">Dulu</span></span>
        </a>

        <nav class="nav-menu">
            <a href="#materi">Materi</a>
            <a href="#kuis">Kuis</a>
            <a href="#simulasi">Simulasi</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <div class="nav-buttons">
            <a href="#kontak" class="btn btn-register">Daftar</a>
            <a href="#kontak" class="btn btn-login">Masuk</a>
        </div>
    </header>


    <main>

        <!-- ================= BAGIAN 1: BERANDA ================= -->
        <section id="beranda" class="hero section-container">

            <div class="hero-content">
                <span class="subtitle">SELAMAT DATANG DI CEKDULU</span>

                <h1>
                    BEST WEBSITE IN
                    <span class="highlight">THE WORLD</span>
                </h1>

                <p>
                    Yuk, belajar mengenali gambar hasil kecerdasan
                    buatan (AI) dan gambar asli dengan cara yang
                    menyenangkan dan mudah dipahami.
                </p>

                <div class="hero-buttons">
                    <a href="#mode" class="btn btn-primary">
                        Mulai Belajar
                    </a>

                    <a href="#materi" class="btn btn-secondary">
                        Pelajari Materi
                    </a>
                </div>
            </div>

            <div class="hero-image">
                <div class="illustration-placeholder">
                    <img 
                        src="{{ asset('images/ilustrasi-cekdulu.png') }}"
                        alt="Ilustrasi CekDulu"
                    >
                </div>
            </div>

        </section>


        <!-- ================= BAGIAN 2: PILIH MODE ================= -->
        <section id="mode" class="mode-section section-container">

            <h2>Pilih Mode Belajar</h2>

            <p class="section-description">
                Tentukan cara belajar yang paling nyaman untukmu.
            </p>

            <div class="mode-wrapper">

                <button class="mode-card" type="button" data-mode="solo">
                    <div class="mode-icon">👩🏻‍🎓</div>

                    <div class="mode-info">
                        <h3>Bermain Sendiri</h3>
                        <p>Pelajar s.d. 17 tahun</p>
                    </div>
                </button>

                <button class="mode-card" type="button" data-mode="group">
                    <div class="mode-icon">👨‍👩‍👧</div>

                    <div class="mode-info">
                        <h3>Bermain Bersama</h3>
                        <p>Dewasa 18–59 tahun</p>
                    </div>
                </button>

            </div>
        </section>


        <!-- ================= BAGIAN KUIS ================= -->

        <section id="kuis" class="quiz-section section-container">

            <div class="quiz-heading">
                <span class="subtitle">UJI PENGETAHUANMU</span>

                <h2>Manakah Gambar yang Merupakan Hasil AI?</h2>

                <p id="quiz-counter">Latihan 1 dari 3</p>
            </div>

            <!-- AREA GAMBAR -->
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



        <!-- ================= BAGIAN 4: SIMULASI ================= -->
        <section id="simulasi" class="simulation-section section-container">

            <span class="subtitle">BELAJAR LEBIH LANJUT</span>

            <h2>Simulasi Mengenali Gambar AI</h2>

            <p>
                Jangan langsung percaya pada setiap gambar yang kamu
                lihat di internet. Perhatikan detail gambar, objek,
                pencahayaan, dan konteks sebelum mengambil kesimpulan.
            </p>

            <a href="#kuis" class="btn btn-primary">
                Coba Simulasi
            </a>

        </section>


        <!-- ================= BAGIAN 5: MATERI ================= -->
        <section id="materi" class="material-section section-container">

            <span class="subtitle">TAMBAH PENGETAHUANMU</span>

            <h2>Materi Belajar</h2>

            <p class="section-description">
                Pelajari berbagai jenis konten yang dapat dihasilkan AI.
            </p>

            <div class="material-wrapper">

                <div class="material-card">
                    <div class="material-icon">🎬</div>

                    <h3>Video AI</h3>

                    <p>
                        Pelajari bagaimana kecerdasan buatan
                        menghasilkan video.
                    </p>

                    <a href="#kontak" class="btn btn-material">
                        Get Started
                    </a>
                </div>


                <div class="material-card">
                    <div class="material-icon">🖼️</div>

                    <h3>Gambar</h3>

                    <p>
                        Kenali perbedaan gambar asli dan gambar
                        buatan AI.
                    </p>

                    <a href="#kontak" class="btn btn-material">
                        Get Started
                    </a>
                </div>


                <div class="material-card">
                    <div class="material-icon">🔊</div>

                    <h3>Suara</h3>

                    <p>
                        Pelajari suara asli dan suara hasil
                        kecerdasan buatan.
                    </p>

                    <a href="#kontak" class="btn btn-material">
                        Get Started
                    </a>
                </div>

            </div>

        </section>


        <!-- ================= BAGIAN 6: KONTAK ================= -->
        <section id="kontak" class="contact-section section-container">

            <span class="subtitle">HUBUNGI KAMI</span>

            <h2>Belajar Mengenali AI Bersama CekDulu</h2>

            <p>
                Mari tingkatkan pemahaman mengenai kecerdasan buatan
                agar lebih bijak dalam menerima informasi digital.
            </p>

            <a href="#beranda" class="btn btn-primary">
                Kembali ke Atas
            </a>

        </section>

    </main>


    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <h3>Cek<span class="text-green">Dulu</span></h3>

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

