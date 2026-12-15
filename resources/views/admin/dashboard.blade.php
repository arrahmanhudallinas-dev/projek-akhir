<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - CekDulu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f6;
            color: #222;
        }

        .navbar {
            background: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #111;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #75dca8;
        }

        .logout {
            padding: 10px 18px;
            background: #83efbd;
            border: 2px solid #111;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #666;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border: 2px solid #111;
            border-radius: 18px;
            box-shadow: 4px 4px 0 #111;
        }

        .stat-card h3 {
            margin-bottom: 15px;
            font-size: 17px;
        }

        .stat-number {
            font-size: 35px;
            font-weight: bold;
            color: #45b983;
        }

        .section {
            background: white;
            padding: 28px;
            margin-top: 30px;
            border: 2px solid #111;
            border-radius: 18px;
        }

        .section h2 {
            margin-bottom: 12px;
        }

        .section p {
            color: #666;
            line-height: 1.6;
        }

        .menu-link {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 18px;
            color: #111;
            background: #83efbd;
            border: 2px solid #111;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: .2s ease;
        }

        .menu-link:hover {
            background: #69cfa1;
            transform: translateY(-2px);
        }

        .menu-link.disabled {
            background: #e5e9e6;
            color: #7b817d;
            border-color: #aeb8b1;
            cursor: not-allowed;
            pointer-events: none;
        }

        @media(max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .section {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">

        <div class="logo">
            Cek<span>Dulu</span> Admin
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">
                Keluar
            </button>
        </form>

    </header>

    <main class="container">

        <div class="welcome">
            <h1>Dashboard Admin</h1>

            <p>
                Selamat datang, {{ auth()->user()->name }}!
                Kelola dan pantau pembelajaran CekDulu di sini.
            </p>
        </div>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Pengguna (Player)</h3>

                <div class="stat-number">
                    {{ $totalPlayer }}
                </div>
            </div>

            <div class="stat-card">
                <h3>Total Administrator</h3>

                <div class="stat-number">
                    {{ $totalAdmin }}
                </div>
            </div>

        </div>

        <div class="section">

            <h2>Analisis Pembelajaran</h2>

            <p>
                Pantau nilai, akurasi, jawaban benar dan salah,
                riwayat pengerjaan, serta perkembangan chapter seluruh pemain.
            </p>

            @if (\Illuminate\Support\Facades\Route::has('admin.analytics'))
                <a href="{{ route('admin.analytics') }}" class="menu-link">
                    Lihat Analisis Pembelajaran &rarr;
                </a>
            @else
                <span class="menu-link disabled" aria-disabled="true">
                    Analisis sedang disiapkan
                </span>
            @endif

        </div>

        <div class="section">

            <h2>Pengelolaan Pengguna</h2>

            <p>
                Pantau jumlah akun yang terdaftar di CekDulu.
                Informasi lebih lengkap mengenai aktivitas pengguna
                akan ditambahkan pada pengembangan berikutnya.
            </p>

        </div>

    </main>

</body>
</html>
