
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
                src="{{ asset('images/Logo.png') }}"
                alt="Logo CekDulu"
                class="cd-logo-image"
            >
        </a>

        <!-- Menu navigasi -->
        <nav class="cd-nav-menu">

            <a href="#materi-pengenalan">Materi</a>

            <!-- Menu Kuis menuju halaman Play -->
            <a href="{{ route('play.index') }}">Kuis</a>

            <!-- Simulasi menuju kuis singkat di landing page -->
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
                        Bermain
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

            <!-- Ilustrasi karakter -->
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

            <div class="contact-card">

                <h2>Kontak</h2>

                <div class="contact-content">

                    <!-- Ilustrasi karakter -->
                    <div class="contact-illustration">

                        <img
                            src="{{ asset('images/KKK.png') }}"
                            alt="Ilustrasi karakter CekDulu"
                        >

                    </div>

                    <!-- Form kontak -->
                    <form
                        class="contact-form"
                        action="mailto:CekDulu@gmail.com"
                        method="POST"
                        enctype="text/plain"
                    >

                        <input
                            type="text"
                            name="Nama"
                            placeholder="Nama Kamu"
                            required
                        >

                        <input
                            type="email"
                            name="Email"
                            placeholder="Email"
                            required
                        >

                        <!-- Pesan dan tombol kirim -->
                        <div class="contact-message">

                            <textarea
                                name="Pesan"
                                placeholder="Ketik pesan kamu"
                                required
                            ></textarea>

                            <button type="submit">
                                Kirim Pesan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER CEKDULU -->
    <footer class="cd-footer">

        <div class="footer-container">

            <!-- Identitas CekDulu -->
            <div class="footer-brand">

                <!-- Logo CekDulu -->
                <img
                    src="{{ asset('images/Logo.png') }}"
                    alt="Logo CekDulu"
                    class="footer-logo"
                >

                <p>
                    Media pembelajaran interaktif untuk membantu
                    masyarakat mengenali gambar hasil Artificial
                    Intelligence (AI) dan gambar asli.
                </p>

            </div>


            <!-- Menu navigasi footer -->
            <div class="footer-links">

                <h3>Jelajahi</h3>

                <a href="#beranda">Beranda</a>

                <a href="#materi-pengenalan">Materi Pembelajaran</a>

                <a href="{{ route('play.index') }}">Mulai Kuis</a>

                <a href="#kuis">Kuis Singkat</a>

            </div>


            <!-- Informasi kontak -->
            <div class="footer-contact">

                <h3>Hubungi Kami</h3>

                <div class="footer-contact-item">
                    <span>Email</span>
                    <a href="mailto:CekDulu@gmail.com">
                        CekDulu@gmail.com
                    </a>
                </div>

                <div class="footer-contact-item">
                    <span>Telepon</span>
                    <a href="tel:085248631862">
                        085248631862
                    </a>
                </div>

                <div class="footer-contact-item">
                    <span>Alamat</span>
                    <p>
                        Banjarmasin, Kalimantan Selatan
                    </p>
                </div>

            </div>

        </div>


        <!-- Copyright -->
        <div class="footer-bottom">

            <p>
                &copy; 2026 CekDulu. All Rights Reserved.
            </p>

            <p>
                Belajar cerdas, kenali sebelum percaya.
            </p>

        </div>

    </footer>

</body>
</html>
