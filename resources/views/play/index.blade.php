
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Kategori Kuis - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #17251e;
        }

        /* ==========================================
           1. BACKGROUND HALAMAN
        ========================================== */

        .play-page {
            position: relative;
            isolation: isolate;

            min-height: 100vh;
            padding: 28px 25px 60px;

            background-color: #83efbf;
            background-image: url('{{ asset('images/latar-hijau.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* ==========================================
           2. KONTEN UTAMA
        ========================================== */

        .play-container {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 950px;
            margin: 0 auto;
        }

        /* ==========================================
           3. TOMBOL KEMBALI
        ========================================== */

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 23px;

            background: #ffffff;
            border: 2px solid #17251e;
            border-radius: 12px;

            color: #17251e;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;

            box-shadow: 3px 3px 0 #17251e;
            transition: .2s ease;
        }

        .back-button:hover {
            background: #83efbf;
            transform: translateY(-2px);
        }

        .back-button:active {
            background: #69cfa1;
            transform: translateY(1px);
            box-shadow: none;
        }

        .back-button:focus-visible {
            outline: 3px solid #347b58;
            outline-offset: 3px;
        }

        /* ==========================================
           4. JUDUL HALAMAN
        ========================================== */

        .play-heading {
            margin: 35px 0 30px;
            text-align: center;
        }

        .play-heading h1 {
            margin: 0;

            color: #17251e;
            font-size: 29px;
            font-weight: 900;
        }

        .play-heading p {
            max-width: 650px;
            margin: 10px auto 0;

            color: #263d32;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ==========================================
           5. KARTU KATEGORI
        ========================================== */

        .play-grid {
            display: grid;

            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
        }

        .play-card {
            display: flex;
            flex-direction: column;

            min-width: 0;
            min-height: 245px;
            padding: 18px 13px 13px;

            border: 2px solid #17251e;
            border-radius: 14px;

            background: #ffffff;
            box-shadow: 5px 5px 0 #17251e;

            color: #17251e;
            text-align: center;
            text-decoration: none;

            transition: .2s ease;
        }

        .play-card:hover {
            transform: translateY(-5px);
            box-shadow: 7px 8px 0 #17251e;
            border-color: #287b51;
        }

        /* ==========================================
           6. IKON DAN NAMA KATEGORI
        ========================================== */

        .play-card h2 {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            margin: 0 0 10px;

            font-size: 21px;
            font-weight: 900;
        }

        .category-icon {
            display: block;

            width: 30px;
            height: 30px;

            object-fit: contain;
            flex-shrink: 0;
        }

        /* ==========================================
           7. DESKRIPSI KATEGORI
        ========================================== */

        .play-card .description {
            min-height: 48px;
            margin: 0;

            color: #405348;
            font-size: 13px;
            line-height: 1.6;
        }

        /* Jumlah materi tersedia */
        .play-card .chapter-count {
            margin-top: auto;
            padding-top: 14px;

            color: #28734c;
            font-size: 12px;
            font-weight: 800;
        }

        /* ==========================================
           8. TOMBOL MULAI BELAJAR
        ========================================== */

        .play-button {
            display: block;

            margin-top: 13px;
            padding: 11px 8px;

            border: 1.5px solid #69cfa1;
            border-radius: 10px;

            background: #69cfa1;
            color: #ffffff;

            font-size: 13px;
            font-weight: 800;

            transition: .2s ease;
        }

        .play-card:hover .play-button {
            background: #48b985;
            border-color: #48b985;
        }

        /* ==========================================
           9. KARAKTER NGOPI
           Menempel di tengah bawah layar browser
        ========================================== */

        .play-decoration {
            position: fixed !important;

            left: 50% !important;
            bottom: -12px !important;

            z-index: 1;

            display: flex;

            width: 310px;
            height: 300px;

            align-items: flex-end;
            justify-content: center;

            transform: translateX(-50%);
            overflow: visible;

            pointer-events: none;
        }

        .play-decoration img {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: contain;
            object-position: center bottom;

            transform: translateY(12px);
            transform-origin: center bottom;
        }

        /* ==========================================
           10. PESAN JIKA KATEGORI KOSONG
        ========================================== */

        .empty-message {
            grid-column: 1 / -1;

            padding: 25px;

            border: 2px solid #17251e;
            border-radius: 14px;

            background: #ffffff;
            text-align: center;
        }

        /* ==========================================
           11. RESPONSIVE TABLET
        ========================================== */

        @media (max-width: 750px) {

            .play-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .play-decoration {
                width: 220px;
                height: 220px;
                bottom: -10px !important;
            }

            .play-decoration img {
                transform: translateY(10px);
            }
        }

        /* ==========================================
           12. RESPONSIVE HP
        ========================================== */

        @media (max-width: 520px) {

            .play-page {
                padding: 22px 16px 40px;
                background-attachment: scroll;
            }

            .play-heading {
                margin: 30px 0 24px;
            }

            .play-heading h1 {
                font-size: 24px;
            }

            .play-heading p {
                font-size: 13px;
            }

            .play-grid {
                grid-template-columns: 1fr;
                gap: 18px;

                max-width: 340px;
                margin: 0 auto;
            }

            .play-card {
                min-height: 215px;
                padding: 17px 13px 12px;
            }

            .play-card h2 {
                font-size: 19px;
            }

            .play-card .description {
                font-size: 13px;
            }

            .play-decoration {
                width: 170px;
                height: 175px;
                bottom: -8px !important;
            }

            .play-decoration img {
                transform: translateY(8px);
            }
        }

        /* ==========================================
           13. HP SANGAT KECIL
        ========================================== */

        @media (max-width: 350px) {

            .play-decoration {
                width: 145px;
                height: 150px;
                bottom: -6px !important;
            }

            .play-heading h1 {
                font-size: 22px;
            }

            .back-button {
                padding: 9px 16px;
                font-size: 12px;
            }
        }

    </style>
</head>

<body>

<div class="play-page">

    <main class="play-container">

        <!-- TOMBOL KEMBALI -->
        <a href="{{ route('home') }}" class="back-button">
            &lt; Kembali
        </a>

        <!-- JUDUL HALAMAN -->
        <header class="play-heading">

            <h1>Pilih Kategori Kuis</h1>

            <p>
                Pilih materi yang ingin kamu pelajari!
                Yuk, kenali konten AI bersama CekDulu.
            </p>

        </header>

        <!-- MENAMPILKAN KATEGORI DARI DATABASE -->
        <section class="play-grid">

            @forelse ($categories as $category)

                @php

                    // Ikon untuk setiap kategori
                    $icons = [
                        'gambar' => 'images/LogoGambar.png',
                        'video'  => 'images/LogoVideo.png',
                        'suara'  => 'images/LogoAudio.png',
                    ];

                    // Deskripsi setiap kategori
                    $descriptions = [
                        'gambar' => 'Belajar mengenali gambar asli dan gambar buatan AI.',
                        'video'  => 'Kenali perbedaan video asli dan video buatan AI.',
                        'suara'  => 'Dengarkan perbedaan suara asli dan suara buatan AI.',
                    ];

                    // Mengambil ikon berdasarkan slug kategori
                    $icon = $icons[$category->slug] ?? null;

                    // Mengambil deskripsi kategori
                    $description = $descriptions[$category->slug]
                        ?? $category->description;

                @endphp

                <!-- KARTU KATEGORI -->
                <a
                    href="{{ route('play.chapters', [
                        'category' => $category->slug
                    ]) }}"
                    class="play-card"
                >

                    <!-- IKON DAN NAMA KATEGORI -->
                    <h2>

                        @if ($icon)

                            <img
                                src="{{ asset($icon) }}"
                                alt=""
                                class="category-icon"
                            >

                        @endif

                        {{ $category->name }}

                    </h2>

                    <!-- DESKRIPSI KATEGORI -->
                    <p class="description">
                        {{ $description }}
                    </p>

                    <!-- JUMLAH MATERI -->
                    <span class="chapter-count">
                        {{ $category->chapters_count }} materi tersedia
                    </span>

                    <!-- TOMBOL MULAI BELAJAR -->
                    <span class="play-button">
                        Mulai Belajar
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

<!-- KARAKTER NGOPI MENEMPEL DI BAWAH LAYAR -->
<div class="play-decoration">

    <img
        src="{{ asset('images/ngopi.png') }}"
        alt="Ilustrasi orang sedang menikmati kopi"
    >

</div>

</body>
</html>
