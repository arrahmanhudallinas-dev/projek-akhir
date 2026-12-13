@extends('layouts.auth')
@section('title', 'Materi Belajar')

@section('content')
<main class="materi">
    <h1>Materi Belajar</h1>
    {{-- $username dikirim dari controller (fungsi materi()). Hasilnya: "Halo, Mas Amba!" --}}
    <p class="welcome">Halo, {{ $username }}! Pilih materi yang mau kamu mainkan.</p>

    {{-- Wadah 3 kartu materi (tersusun 3 kolom) --}}
    <section class="grid">
        {{-- @foreach = perulangan: kode kartu ditulis sekali, dipakai 3 kali sesuai daftar.
             Tiap data berisi [judul, deskripsi]. Mau tambah kartu? Tambah 1 baris di daftar ini. --}}
        @foreach ([
            ['Video AI', 'Video AI, Dan Video Asli'],
            ['Gambar',   'Hewan, Pemandangan, Manusia, Berita Terkini'],
            ['Suara',    'Suara AI, Dan Suara Asli'],
        ] as [$judul, $deskripsi])
            <article class="kartu">
                {{-- Judul & deskripsi diambil dari daftar di atas --}}
                <h2>{{ $judul }}</h2>
                <p>{{ $deskripsi }}</p>
                {{-- Tombol sementara: menampilkan pemberitahuan "akan segera hadir".
                     Nanti bisa diganti jadi link ke halaman permainan --}}
                <button class="btn" onclick="alert('Materi {{ $judul }} akan segera hadir.')">Mulai Bermain</button>
            </article>
        @endforeach
    </section>

    {{-- Tombol Keluar memakai form POST (lebih aman daripada link biasa) --}}
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="btn keluar">Keluar</button>
    </form>
</main>
@endsection