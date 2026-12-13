
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Kuis - CekDulu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* =====================================
           [UBAHAN DEMO 1] BACKGROUND HALAMAN
           Menggunakan gambar latar-hijau.jpg
           dari folder public/images.
        ===================================== */
        .play-page {
            min-height: 100vh;
            padding: 35px 25px 60px;

            background-color: #83efbf;
            background-image: url("{{ asset('images/latar-hijau.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .play-container {
            width: 100%;
            max-width: 950px;
            margin: auto;
        }

        /* =====================================
           [UBAHAN DEMO 2] TOMBOL KEMBALI
           Warna awal putih.
           Hover menjadi hijau pastel.
           Active menjadi hijau pastel lebih gelap.
        ===================================== */
        .back-button {
            display: inline-block;
            padding: 10px 30px;
            border: 2px solid #111;
            border-radius: 12px;

            background-color: #ffffff;
            color: #111;

            text-decoration: none;
            font-weight: 700;
            font-size: 14px;

            transition: 0.2s ease;
        }

        /* Efek ketika mouse diarahkan ke tombol */
        .back-button:hover {
            background-color: #eafff3;
            transform: translateY(-2px);
        }

        /* Efek ketika tombol ditekan */
        .back-button:active {
            background-color: #b9efd3;
            transform: scale(0.96);
        }

        /* Efek fokus keyboard */
        .back-button:focus-visible {
            outline: 3px solid #347b58;
            outline-offset: 3px;
        }

        /* =====================================
           JUDUL HALAMAN
        ===================================== */
        .play-heading {
            margin: 42px 0 38px;
            text-align: center;
        }

        .play-heading h1 {
            margin: 0;
            color: #111;
            font-size: 28px;
            font-weight: 800;
        }

        .play-heading p {
            margin-top: 9px;
            color: #263d32;
            font-size: 14px;
        }

        /* =====================================
           KARTU KATEGORI
        ===================================== */
        .play-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
        }

        .play-card {
            display: flex;
            flex-direction: column;

            min-height: 245px;
            padding: 18px 13px 13px;

            border: 2px solid #111;
            border-radius: 14px;

            background: white;
            box-shadow: 5px 5px 0 #111;

            color: #111;
            text-align: center;
            text-decoration: none;

            transition: 0.2s ease;
        }

        .play-card:hover {
            transform: translateY(-5px);
            box-shadow: 7px 8px 0 #111;
        }

        /* =====================================
           [UBAHAN DEMO 3] POSISI IKON KATEGORI
           Flexbox mengatur ikon dan tulisan
           agar sejajar secara horizontal.
        ===================================== */
        .play-card h2 {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            margin: 0 0 10px;
            font-size: 21px;
            font-weight: 800;
        }

        /* =====================================
           [UBAHAN DEMO 4] UKURAN IKON
           Width dan height membatasi ukuran
           gambar menjadi 28 x 28 piksel.
           Object-fit menjaga proporsi gambar.
        ===================================== */
        .play-card h2 .category-icon {
            display: inline-block !important;

            width: 28px !important;
            height: 28px !important;

            min-width: 28px;
            max-width: 28px !important;

            min-height: 28px;
            max-height: 28px !important;

            object-fit: contain;
            vertical-align: middle;
            flex-shrink: 0;

            margin: 0;
            padding: 0;
            border: none;
            box-shadow: none;
        }

        /* Deskripsi kategori */
        .play-card .description {
            min-height: 45px;
            margin: 0;

            font-size: 13px;
            line-height: 1.5;
        }

        /* Jumlah chapter */
        .play-card .chapter-count {
            margin-top: auto;
            padding-top: 14px;

            color: #347b58;
            font-size: 12px;
            font-weight: 700;
        }

        /* Tombol mulai bermain */
        .play-button {
            display: block;
            margin-top: 13px;
            padding: 11px 8px;

            border-radius: 10px;
            background: #69cfa1;

            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .play-card:hover .play-button {
            background: #48b985;
        }

        /* Pesan jika kategori kosong */
        .empty-message {
            grid-column: 1 / -1;
            padding: 25px;

            border: 2px solid #111;
            border-radius: 14px;

            background: white;
            text-align: center;
        }

        /* =====================================
           RESPONSIVE TABLET
           Berlaku pada layar maksimal 750px.
        ===================================== */
        @media (max-width: 750px) {
            .play-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }
        }

        /* =====================================
           RESPONSIVE HP
           Berlaku pada layar maksimal 520px.
        ===================================== */
        @media (max-width: 520px) {
            .play-page {
                padding: 25px 18px 40px;
                background-position: center;
            }

            .play-heading {
                margin: 38px 0 27px;
            }

            .play-heading h1 {
                font-size: 24px;
            }

            .play-grid {
                grid-template-columns: 1fr;
                gap: 20px;

                max-width: 340px;
                margin: auto;
            }

            .play-card {
                min-height: 220px;
            }
        }

    </style>
</head>

<body>

<div class="play-page">

    <main class="play-container">

        <!-- Tombol kembali ke halaman utama -->
        <a href="{{ route('home') }}" class="back-button">
            &lt; Kembali
        </a>

        <!-- Judul halaman -->
        <header class="play-heading">
            <h1>Pilih Kategori Kuis</h1>
            <p>
                Yuk, pilih materi yang ingin kamu mainkan!
            </p>
        </header>

        <!-- =====================================
             MENAMPILKAN KATEGORI DARI DATABASE
        ====================================== -->
        <section class="play-grid">

            @forelse ($categories as $category)

                @php

                    /* =====================================
                       [UBAHAN DEMO 5] PEMETAAN IKON
                       Array menghubungkan slug kategori
                       dengan lokasi file gambar.
                    ===================================== */

                    $icons = [
                        'gambar' => 'images/LogoGambar.png',
                        'video'  => 'images/LogoVideo.png',
                        'suara'  => 'images/LogoAudio.png',
                    ];

                    /* Deskripsi setiap kategori */
                    $descriptions = [
                        'gambar' => 'Gambar AI dan gambar asli',
                        'video'  => 'Video AI dan video asli',
                        'suara'  => 'Suara AI dan suara asli',
                    ];

                    /* Mengambil ikon berdasarkan slug kategori */
                    $icon = $icons[$category->slug] ?? null;

                    /* Mengambil deskripsi kategori */
                    $description = $descriptions[$category->slug]
                        ?? $category->description;

                @endphp

                <!-- Kartu kategori -->
                <a
                    href="{{ route('play.chapters', [
                        'category' => $category->slug
                    ]) }}"
                    class="play-card"
                >

                    <!-- =====================================
                         [UBAHAN DEMO 6] MENAMPILKAN GAMBAR
                         Asset() digunakan untuk mengambil
                         alamat gambar dari folder public.
                    ====================================== -->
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

                    <!-- Deskripsi kategori -->
                    <p class="description">
                        {{ $description }}
                    </p>

                    <!-- Jumlah chapter tersedia -->
                    <span class="chapter-count">
                        {{ $category->chapters_count }} Chapter tersedia
                    </span>

                    <!-- Tombol mulai bermain -->
                    <span class="play-button">
                        Mulai Bermain
                    </span>

                </a>

            @empty

                <!-- Ditampilkan jika kategori belum tersedia -->
                <div class="empty-message">
                    Belum ada kategori kuis tersedia.
                </div>

            @endforelse

        </section>

    </main>

</div>

</body>
</html>
