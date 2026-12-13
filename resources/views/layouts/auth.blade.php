{{-- KERANGKA UTAMA: dipakai bersama oleh halaman login, username, dan materi --}}
<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Supaya huruf/karakter Indonesia tampil benar --}}
    <meta charset="UTF-8">
    {{-- Supaya tampilan menyesuaikan lebar layar HP --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Judul tab browser. @yield('title') diisi dari tiap halaman, misal "Masuk - CekDulu" --}}
    <title>@yield('title') - CekDulu</title>

    {{-- Memuat font Poppins dari Google Fonts (perlu internet) --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Memuat file desain public/css/auth.css. Kalau baris ini dihapus, halaman tampil polos tanpa warna --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    {{-- Di sinilah isi tiap halaman (login/username/materi) dimasukkan --}}
    @yield('content')
</body>
</html>