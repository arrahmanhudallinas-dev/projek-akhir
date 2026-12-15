
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CekDulu - Sebelum Kamu Percaya!</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/quiz.js') }}" defer></script>

    <style>
        /* ==========================================
           1. MATERI PAHAMI TENTANG AI
        ========================================== */

        .ai-intro {
            display: grid !important;
            grid-template-columns: minmax(280px, 380px) 1fr;
            align-items: center;
            gap: 55px;
            width: 100%;
            max-width: 1350px;
            margin: 45px auto 65px !important;
            padding: 35px 4.5% !important;
            background: transparent !important;
        }

        /* Gambar sudah memiliki card sendiri, tidak diberi card tambahan */
        .ai-intro-image {
            display: flex !important;
            width: 100% !important;
            height: 350px !important;
            align-items: center;
            justify-content: center;
            overflow: visible !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        .ai-intro-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .ai-kicker {
            display: inline-block;
            margin-bottom: 12px;
            padding: 8px 14px;
            border-radius: 30px;
            background: #dff8e9;
            color: #246b48;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .ai-intro-content h2 {
            margin: 0 0 17px;
            color: #17251e;
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 900;
            line-height: 1.3;
        }

        .ai-intro-content p {
            margin: 0 0 16px;
            color: #303d34;
            font-size: 16px;
            line-height: 1.85;
        }

        /* ==========================================
           2. PEMBUNGKUS DAN JUDUL MATERI
        ========================================== */

        .ai-learning-section {
            width: 100%;
            max-width: 1250px;
            margin: 65px auto;
            padding: 20px 4.5%;
            background: transparent !important;
        }

        .ai-section-heading {
            max-width: 780px;
            margin: 0 auto 32px;
            text-align: center;
        }

        .ai-section-heading span {
            display: inline-block;
            margin-bottom: 10px;
            color: #287b51;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: .6px;
        }

        .ai-section-heading h2 {
            margin: 0 0 12px;
            color: #17251e;
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 900;
            line-height: 1.3;
        }

        .ai-section-heading p {
            margin: 0;
            color: #405348;
            font-size: 16px;
            line-height: 1.8;
        }

        /* ==========================================
           3. KARTU MATERI TANPA SHADOW
        ========================================== */

        .ai-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .ai-card {
            min-width: 0;
            min-height: 235px;
            padding: 24px 21px;
            border: 2px solid #17251e;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: none !important;
            transition: .2s ease;
        }

        .ai-card:hover {
            border-color: #287b51;
            transform: translateY(-3px);
            box-shadow: none !important;
        }

        .ai-card-number {
            display: flex;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
            border: 1.5px solid #17251e;
            border-radius: 12px;
            background: #83efbf;
            color: #17251e;
            font-size: 17px;
            font-weight: 900;
        }

        .ai-card h3 {
            margin: 0 0 11px;
            color: #17251e;
            font-size: 19px;
            font-weight: 900;
            line-height: 1.4;
        }

        .ai-card p {
            margin: 0;
            color: #405348;
            font-size: 15px;
            line-height: 1.8;
        }

        /* ==========================================
           4. IKON PROSES PEMBUATAN AI
        ========================================== */

        .ai-process {
            margin-top: 55px;
        }

        .ai-process-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .ai-process-card {
            min-width: 0;
            padding: 21px 16px;
            border: 2px solid #17251e;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: none !important;
            text-align: center;
        }

        .ai-process-icon {
            display: flex;
            width: 70px;
            height: 70px;
            flex: 0 0 70px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            overflow: hidden;
            border: 1.5px solid #17251e;
            border-radius: 15px;
            background: #e3f9ed;
        }

        .ai-process-icon img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: none;
            padding: 0;
            object-fit: cover;
            object-position: center;
            border-radius: 13px;
        }

        .ai-process-icon .process-icon-fallback {
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            color: #246b48;
            font-size: 30px;
        }

        .ai-process-card h3 {
            margin: 0 0 9px;
            color: #17251e;
            font-size: 17px;
            font-weight: 900;
            line-height: 1.4;
        }

        .ai-process-card p {
            margin: 0;
            color: #405348;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ==========================================
           5. KARTU CARA MEMBANDINGKAN GAMBAR
        ========================================== */

        .ai-comparison-section {
            margin-top: 70px;
        }

        .ai-tip-card {
            min-height: 250px;
        }

        .ai-tip-icon {
            display: flex;
            width: 55px;
            height: 55px;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            overflow: hidden;
            border: 1.5px solid #17251e;
            border-radius: 13px;
            background: #e3f9ed;
        }

        .ai-tip-icon img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: none;
            padding: 0;
            object-fit: cover;
            object-position: center;
            border-radius: 11px;
        }

        /* ==========================================
           6. CATATAN PENELITIAN
        ========================================== */

        .ai-research-note {
            margin-top: 28px;
            padding: 24px;
            border: 2px solid #17251e;
            border-radius: 16px;
            background: #e9fbf1;
            box-shadow: none !important;
        }

        .ai-research-note h3 {
            margin: 0 0 10px;
            color: #17251e;
            font-size: 19px;
            font-weight: 900;
        }

        .ai-research-note p {
            margin: 0;
            color: #30483a;
            font-size: 15px;
            line-height: 1.8;
        }

        /* ==========================================
           7. SUMBER JURNAL
        ========================================== */

        .ai-sources {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-top: 23px;
        }

        .ai-source-link {
            display: block;
            padding: 16px;
            border: 1.5px solid #17251e;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: none !important;
            color: #246b48;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.6;
            text-decoration: none;
            transition: .2s ease;
        }

        .ai-source-link:hover {
            background: #e9fbf1;
        }

        .ai-source-link small {
            display: block;
            margin-top: 6px;
            color: #52645a;
            font-size: 11px;
            font-weight: 600;
        }

        /* ==========================================
           8. RESPONSIVE TABLET
        ========================================== */

        @media (max-width: 850px) {
            .ai-intro {
                grid-template-columns: minmax(220px, 300px) 1fr;
                gap: 30px;
            }

            .ai-intro-image {
                height: 290px !important;
            }

            .ai-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ai-process-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ai-sources {
                grid-template-columns: 1fr;
            }
        }

        /* ==========================================
           9. RESPONSIVE HP
        ========================================== */

        @media (max-width: 600px) {
            .ai-intro {
                grid-template-columns: 1fr;
                gap: 25px;
                margin: 35px auto 45px !important;
                padding: 25px 6% !important;
            }

            .ai-intro-image {
                width: 100% !important;
                max-width: 320px;
                height: 270px !important;
                margin: 0 auto;
            }

            .ai-intro-content h2 {
                font-size: 27px;
            }

            .ai-intro-content p {
                font-size: 15px;
                line-height: 1.8;
            }

            .ai-learning-section {
                margin: 40px auto;
                padding: 20px 6%;
            }

            .ai-section-heading {
                margin-bottom: 24px;
            }

            .ai-section-heading h2 {
                font-size: 25px;
            }

            .ai-section-heading p {
                font-size: 14px;
            }

            .ai-card-grid,
            .ai-process-grid,
            .ai-sources {
                grid-template-columns: 1fr;
            }

            .ai-card {
                min-height: 0;
                padding: 20px;
            }

            .ai-card h3 {
                font-size: 18px;
            }

            .ai-card p {
                font-size: 14px;
            }

            .ai-process-card {
                padding: 20px;
            }

            .ai-research-note {
                padding: 19px;
            }

            .ai-research-note p {
                font-size: 14px;
            }
        }

        /* ==========================================
           10. LABEL KUIS
        ========================================== */

        .cd-quickquiz .quiz-heading .subtitle {
            display: inline-block;
            margin-bottom: 12px;
            padding: 8px 14px;
            border-radius: 30px;
            background: #dff8e9;
            color: #246b48 !important;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .4px;
            opacity: 1 !important;
        }

        /* ==========================================
           11. ILUSTRASI ORANG DI KARTU KONTAK
           Gambar diperbesar tanpa mengubah ukuran card
        ========================================== */

        .contact-illustration {
            height: 245px !important;
            overflow: visible !important;
        }

        .contact-illustration img {
            width: auto !important;
            max-width: none !important;
            height: 300px !important;
            object-fit: contain !important;
            object-position: center bottom !important;
            transform: scale(1.08);
            transform-origin: center bottom;
        }

        /* Tablet */
        @media (max-width: 900px) {
            .contact-illustration {
                height: 220px !important;
            }

            .contact-illustration img {
                height: 285px !important;
                max-width: 100% !important;
            }
        }

        /* HP */
        @media (max-width: 600px) {
            .contact-illustration {
                height: 175px !important;
                overflow: visible !important;
            }

            .contact-illustration img {
                width: auto !important;
                max-width: 100% !important;
                height: 235px !important;
                transform: scale(1.04);
            }
        }
        .cd-user-name {
            font-size: 14px;
            font-weight: 700;
            color: #17251e;
        }

    </style>
</head>

<body class="cekdulu-home">

    <!-- ==========================================
         NAVBAR CEKDULU
         Logo tetap menggunakan Logo.png
    ========================================== -->

    <header class="cd-navbar">

        <a href="#beranda" class="cd-logo" aria-label="CekDulu - Beranda">
            <img
                src="{{ asset('images/Logo.png') }}"
                alt="Logo CekDulu"
                class="cd-logo-image"
            >
        </a>

        <nav class="cd-nav-menu">
            <a href="#pahami-ai">Kenali AI</a>
            <a href="{{ route('play.index') }}">Kuis</a>
            <a href="#kuis">Simulasi</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <div class="cd-nav-buttons">

        @auth

            <span class="cd-user-name">
                Halo, {{ Auth::user()->name }}
            </span>

            @if (Auth::user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}" class="cd-btn-login">
                    Dashboard
                </a>

            @elseif (Auth::user()->role === 'player')

                <a href="{{ route('play.index') }}" class="cd-btn-login">
                    Bermain
                </a>

            @endif

            <form action="{{ route('logout') }}" method="POST"
                style="display: inline;">
                @csrf
                <button type="submit" class="cd-btn-register">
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

        <!-- ======================================
             1. BERANDA
        ======================================= -->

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

            <!-- Ilustrasi beranda tetap dipertahankan -->
            <div class="cd-hero-image">
                <img
                    src="{{ asset('images/hero-keluarga.png') }}"
                    alt="Ilustrasi keluarga belajar mengenali informasi AI"
                >
            </div>

        </section>


        <!-- ======================================
             2. PAHAMI TENTANG AI
        ======================================= -->

        <section id="pahami-ai" class="cd-intro ai-intro">

            <!-- Gambar pengenalan dengan card bawaan gambar -->
            <div class="cd-intro-image ai-intro-image">
                <img
                    src="{{ asset('images/iconLogoA.png') }}"
                    alt="Ilustrasi karakter CekDulu"
                >
            </div>

            <div class="cd-intro-content ai-intro-content">

                <span class="ai-kicker">
                    MATERI PEMBELAJARAN
                </span>

                <h2>
                    Pahami tentang AI
                </h2>

                <p>
                    Kecerdasan Buatan atau Artificial Intelligence (AI)
                    adalah teknologi yang memungkinkan komputer mempelajari
                    pola dari data dan menggunakannya untuk melakukan tugas
                    tertentu.
                </p>

                <p>
                    AI dapat membantu mengenali gambar, memahami bahasa,
                    membuat suara, hingga menghasilkan gambar dan video baru.
                    Namun, bagaimana sebenarnya AI dibuat dan bagaimana kita
                    mengenali hasil buatannya?
                </p>

            </div>

        </section>


        <!-- ======================================
             3. BAGAIMANA AI DIBUAT?
        ======================================= -->

        <section id="cara-kerja-ai" class="ai-learning-section">

            <div class="ai-section-heading">
                <span>CARA KERJA KECERDASAN BUATAN</span>

                <h2>
                    Bagaimana AI Dibuat?
                </h2>

                <p>
                    AI tidak langsung bisa menghasilkan gambar atau menjawab
                    pertanyaan. Sistem tersebut perlu melalui proses
                    pengembangan dan pelatihan terlebih dahulu.
                </p>
            </div>

            <div class="ai-card-grid">

                <article class="ai-card">
                    <div class="ai-card-number">01</div>

                    <h3>
                        Mengumpulkan Data
                    </h3>

                    <p>
                        Pengembang menyiapkan banyak contoh data, seperti
                        gambar, tulisan, suara, atau video. Data menjadi
                        bahan pembelajaran bagi model AI.
                    </p>
                </article>


                <article class="ai-card">
                    <div class="ai-card-number">02</div>

                    <h3>
                        Melatih Model AI
                    </h3>

                    <p>
                        Model mempelajari pola dari data yang diberikan.
                        Selama pelatihan, sistem menyesuaikan parameter
                        agar hasil yang dihasilkan semakin mendekati
                        tujuan pembelajaran.
                    </p>
                </article>


                <article class="ai-card">
                    <div class="ai-card-number">03</div>

                    <h3>
                        Menguji Hasilnya
                    </h3>

                    <p>
                        Model diuji menggunakan data yang berbeda dari
                        data pelatihan. Pengembang memeriksa kualitas,
                        ketepatan, dan kekurangan hasilnya.
                    </p>
                </article>

            </div>


            <!-- ======================================
                 4. DARI PERINTAH MENJADI GAMBAR
            ======================================= -->

            <div class="ai-process">

                <div class="ai-section-heading">

                    <span>
                        CONTOH PEMBUATAN GAMBAR AI
                    </span>

                    <h2>
                        Dari Perintah Menjadi Gambar
                    </h2>

                    <p>
                        Salah satu teknologi pembuat gambar menggunakan
                        model diffusion. Pengguna memberikan perintah,
                        kemudian model membentuk gambar secara bertahap.
                    </p>

                </div>

                @php

                    // Mencari gambar di folder images utama atau tingkatan.
                    $findProcessImage = function ($filename) {

                        $locations = [
                            'images/' . $filename,
                            'images/tingkatan/' . $filename,
                        ];

                        foreach ($locations as $location) {

                            if (file_exists(public_path($location))) {
                                return $location;
                            }

                        }

                        return null;
                    };

                    // Menghubungkan gambar dengan setiap tahap.
                    $processImages = [
                        'prompt' => $findProcessImage('cogCat.png'),
                        'noise' => $findProcessImage('noise.png'),
                        'denoise' => $findProcessImage('lownoise.png'),
                        'result' => $findProcessImage('kakakaaa.png'),
                    ];

                @endphp

                <div class="ai-process-grid">

                    <!-- TAHAP 1: PERINTAH TEKS -->
                    <article class="ai-process-card">

                        <div class="ai-process-icon">

                            @if ($processImages['prompt'])

                                <img
                                    src="{{ asset($processImages['prompt']) }}"
                                    alt="Ilustrasi perintah teks"
                                >

                            @else

                                <span class="process-icon-fallback">
                                    ✍️
                                </span>

                            @endif

                        </div>

                        <h3>
                            1. Perintah Teks
                        </h3>

                        <p>
                            Pengguna menulis perintah atau prompt
                            yang menjelaskan gambar yang ingin dibuat.
                        </p>

                    </article>


                    <!-- TAHAP 2: NOISE AWAL -->
                    <article class="ai-process-card">

                        <div class="ai-process-icon">

                            @if ($processImages['noise'])

                                <img
                                    src="{{ asset($processImages['noise']) }}"
                                    alt="Ilustrasi noise awal"
                                >

                            @else

                                <span class="process-icon-fallback">
                                    🌫️
                                </span>

                            @endif

                        </div>

                        <h3>
                            2. Noise Awal
                        </h3>

                        <p>
                            Proses pembentukan gambar dapat dimulai
                            dari pola acak yang disebut noise.
                        </p>

                    </article>


                    <!-- TAHAP 3: MENGURANGI NOISE -->
                    <article class="ai-process-card">

                        <div class="ai-process-icon">

                            @if ($processImages['denoise'])

                                <img
                                    src="{{ asset($processImages['denoise']) }}"
                                    alt="Ilustrasi pengurangan noise"
                                >

                            @else

                                <span class="process-icon-fallback">
                                    🧹
                                </span>

                            @endif

                        </div>

                        <h3>
                            3. Mengurangi Noise
                        </h3>

                        <p>
                            Model mengurangi noise secara bertahap
                            agar bentuk dan detail gambar mulai terlihat.
                        </p>

                    </article>


                    <!-- TAHAP 4: GAMBAR TERBENTUK -->
                    <article class="ai-process-card">

                        <div class="ai-process-icon">

                            @if ($processImages['result'])

                                <img
                                    src="{{ asset($processImages['result']) }}"
                                    alt="Ilustrasi hasil gambar AI"
                                >

                            @else

                                <span class="process-icon-fallback">
                                    🖼️
                                </span>

                            @endif

                        </div>

                        <h3>
                            4. Gambar Terbentuk
                        </h3>

                        <p>
                            Setelah proses selesai, model menghasilkan
                            gambar sesuai perintah yang diberikan.
                        </p>

                    </article>

                </div>

            </div>

        </section>


        <!-- ======================================
             5. CARA MEMBEDAKAN GAMBAR AI DAN ASLI
        ======================================= -->

        <section
            id="bandingkan-ai"
            class="ai-learning-section ai-comparison-section"
        >

            <div class="ai-section-heading">

                <span>
                    BELAJAR MENGAMATI MEDIA
                </span>

                <h2>
                    Bagaimana Membedakan Gambar AI dan Asli?
                </h2>

                <p>
                    Jangan hanya melihat sekilas. Amati beberapa bagian
                    gambar dan periksa informasi pendukungnya sebelum
                    mengambil kesimpulan.
                </p>

            </div>

            <div class="ai-card-grid">

                <!-- KARTU 1: DETAIL GAMBAR -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/ping.png') }}"
                            alt="Ikon pencarian dan pemeriksaan detail"
                        >
                    </div>

                    <h3>
                        Perhatikan Detail Gambar
                    </h3>

                    <p>
                        Amati bagian kecil seperti jari, wajah, tulisan,
                        bentuk benda, pola, dan latar belakang.
                        Perhatikan apakah ada bentuk yang tidak masuk akal
                        atau tidak konsisten.
                    </p>

                </article>


                <!-- KARTU 2: CAHAYA DAN BAYANGAN -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/cahaya.png') }}"
                            alt="Ikon cahaya dan bayangan"
                        >
                    </div>

                    <h3>
                        Periksa Cahaya dan Bayangan
                    </h3>

                    <p>
                        Perhatikan arah cahaya, bayangan, pantulan,
                        serta hubungan antara objek dan lingkungan.
                        Apakah semuanya terlihat sesuai dengan keadaan
                        pada gambar?
                    </p>

                </article>


                <!-- KARTU 3: SUMBER GAMBAR -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/bumi.png') }}"
                            alt="Ikon sumber informasi"
                        >
                    </div>

                    <h3>
                        Periksa Sumber Gambar
                    </h3>

                    <p>
                        Cari tahu siapa yang mengunggah gambar, kapan
                        gambar dibagikan, dan apakah ada sumber asli
                        atau informasi lain yang dapat mendukung
                        kebenarannya.
                    </p>

                </article>


                <!-- KARTU 4: INFORMASI ASAL MEDIA -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/ping.png') }}"
                            alt="Ikon pemeriksaan informasi asal media"
                        >
                    </div>

                    <h3>
                        Periksa Informasi Asal Media
                    </h3>

                    <p>
                        Jika tersedia, periksa metadata atau Content
                        Credentials untuk mengetahui informasi tentang
                        pembuat dan riwayat pengeditan suatu gambar.
                    </p>

                </article>


                <!-- KARTU 5: MEMBANDINGKAN SUMBER -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/caps.png') }}"
                            alt="Ikon perbandingan media"
                        >
                    </div>

                    <h3>
                        Bandingkan dengan Sumber Lain
                    </h3>

                    <p>
                        Cari gambar serupa dan cocokkan informasi
                        tempat, peristiwa, objek, atau orang dengan
                        sumber lain yang dapat dipercaya.
                    </p>

                </article>


                <!-- KARTU 6: VERIFIKASI -->
                <article class="ai-card ai-tip-card">

                    <div class="ai-tip-icon">
                        <img
                            src="{{ asset('images/ve.png') }}"
                            alt="Ikon verifikasi informasi"
                        >
                    </div>

                    <h3>
                        Jangan Terburu-buru Menilai
                    </h3>

                    <p>
                        Satu kejanggalan belum cukup untuk membuktikan
                        gambar adalah AI. Gunakan beberapa petunjuk
                        sekaligus sebelum menyimpulkan.
                    </p>

                </article>

            </div>


            <!-- CATATAN HASIL PENELITIAN -->
            <div class="ai-research-note">

                <h3>
                    Tahukah Kamu?
                </h3>

                <p>
                    Penelitian yang diterbitkan di jurnal
                    <strong>Frontiers in Artificial Intelligence (2025)</strong>
                    melibatkan 104 peserta yang diminta menilai 50 gambar:
                    25 foto asli dan 25 gambar buatan AI. Tingkat jawaban
                    yang benar secara keseluruhan adalah 63,7% dalam
                    percobaan tersebut. Ini menunjukkan bahwa membedakan
                    gambar AI dan asli memang tidak selalu mudah.
                </p>

            </div>


            <!-- PESAN PENTING -->
            <div class="ai-research-note">

                <h3>
                    Ingat, Tidak Ada Satu Cara yang Selalu Pasti
                </h3>

                <p>
                    Gambar AI semakin realistis. Sebaliknya, foto asli juga
                    dapat mengalami pengeditan. Alat pendeteksi AI, metadata,
                    dan petunjuk visual dapat membantu, tetapi tidak boleh
                    dijadikan satu-satunya dasar penilaian.
                </p>

            </div>

        </section>


        <!-- ======================================
             6. SUMBER MATERI
        ======================================= -->

        <section class="ai-learning-section">

            <div class="ai-section-heading">

                <span>
                    REFERENSI PEMBELAJARAN
                </span>

                <h2>
                    Sumber Bacaan
                </h2>

                <p>
                    Materi ini dirangkum dari penelitian dan publikasi
                    yang membahas AI generatif serta pemeriksaan
                    keaslian konten digital.
                </p>

            </div>

            <div class="ai-sources">

                <a
                    href="https://doi.org/10.1137/23M1626232"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="ai-source-link"
                >
                    Diffusion Models for Generative Artificial Intelligence

                    <small>
                        Higham, Higham, dan Grindrod · SIAM Review
                    </small>
                </a>


                <a
                    href="https://doi.org/10.3389/frai.2025.1707336"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="ai-source-link"
                >
                    What You See Is Not What You Get Anymore

                    <small>
                        Högemann, Betke, dan Thomas · Frontiers · 2025
                    </small>
                </a>


                <a
                    href="https://doi.org/10.6028/NIST.AI.100-4"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="ai-source-link"
                >
                    Reducing Risks Posed by Synthetic Content

                    <small>
                        National Institute of Standards and Technology · 2024
                    </small>
                </a>

            </div>

        </section>


        <!-- ======================================
             7. KUIS SINGKAT
             Tetap mempertahankan 3 soal lama
        ======================================= -->

        <section id="kuis" class="quiz-section cd-quickquiz">

            <div class="quiz-heading">

                <span class="subtitle">
                    UJI PENGETAHUANMU
                </span>

                <h2>
                    Manakah Gambar yang Merupakan Hasil AI?
                </h2>

                <p>
                    Coba tebak gambar mana yang dibuat menggunakan
                    kecerdasan buatan.
                </p>

                <p id="quiz-counter">
                    Latihan 1 dari 3
                </p>

            </div>

            <div class="quiz-content">

                <!-- GAMBAR PILIHAN KIRI -->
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


                <!-- GAMBAR PILIHAN KANAN -->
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


            <!-- FEEDBACK KUIS -->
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


            <!-- HASIL KUIS -->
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


        <!-- ======================================
             8. BAGIAN KONTAK
        ======================================= -->

        <section id="kontak" class="cd-contact">

            <div class="contact-card">

                <h2>Kontak</h2>

                <div class="contact-content">

                    <!-- Ilustrasi orang KKK.png diperbesar melalui CSS -->
                    <div class="contact-illustration">

                        <img
                            src="{{ asset('images/KKK.png') }}"
                            alt="Ilustrasi karakter CekDulu"
                        >

                    </div>
  
                    <!-- FORM KONTAK -->
                    <form
                        class="contact-form"
                        action="{{ route('contact.store') }}"
                        method="POST"
                    >
                        @csrf
                        @if (session('contact_success'))
                            <div style="
                                margin-bottom: 16px;
                                padding: 12px 16px;
                                border-radius: 8px;
                                background: #d1fae5;
                                color: #065f46;
                                font-weight: 600;
                            ">
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        <input
                            type="text"
                            name="name"
                            placeholder="Nama Kamu"
                            value="{{ old('name') }}"
                            required
                        >

                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            required
                        >

                        <div class="contact-message">
                            <textarea
                                name="message"
                                placeholder="Ketik pesan kamu"
                                required
                            >{{ old('message') }}</textarea>

                            <button type="submit">
                                Kirim Pesan
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- ======================================
         9. FOOTER CEKDULU
    ======================================= -->

    <footer class="cd-footer">

        <div class="footer-container">

            <!-- IDENTITAS CEKDULU -->
            <div class="footer-brand">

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


            <!-- MENU FOOTER -->
            <div class="footer-links">

                <h3>Jelajahi</h3>

                <a href="#beranda">
                    Beranda
                </a>

                <a href="#pahami-ai">
                    Kenali AI
                </a>

                <a href="{{ route('play.index') }}">
                    Mulai Kuis
                </a>

                <a href="#kuis">
                    Kuis Singkat
                </a>

            </div>
            

            <!-- KONTAK FOOTER -->
            <div class="footer-contact">

                <h3>Hubungi Kami</h3>

                <!-- Email membuka halaman Gmail -->
                <div class="footer-contact-item">

                    <span>Email</span>

                    <a
                        href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=CekDulu%40gmail.com"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        CekDulu@gmail.com
                    </a>

                </div>


                <!-- Nomor telepon -->
                <div class="footer-contact-item">

                    <span>Telepon</span>

                    <a href="tel:085248631862">
                        085248631862
                    </a>

                </div>


                <!-- Alamat membuka Google Maps -->
                <div class="footer-contact-item">

                    <span>Alamat</span>

                    <a
                        href="https://www.google.com/maps/search/?api=1&amp;query=Banjarmasin%2C%20Kalimantan%20Selatan"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Banjarmasin, Kalimantan Selatan
                        · Lihat di Google Maps
                    </a>

                </div>

            </div>

        </div>


        <!-- COPYRIGHT -->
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
