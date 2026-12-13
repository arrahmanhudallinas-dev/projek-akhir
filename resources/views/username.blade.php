{{-- Memakai kerangka yang sama dengan halaman login --}}
@extends('layouts.auth')
@section('title', 'Buat Username')

@section('content')
<main class="card">
    {{-- Logo dan tombol X (sama seperti halaman login) --}}
    <a class="logo" href="{{ route('login') }}"><span class="badge">C</span><span>Cek<span class="dul">Dulu</span></span></a>
    <a class="close" href="{{ route('login') }}" aria-label="Tutup">+</a>

    {{-- Gambar maskot --}}
    <img class="maskot" src="{{ asset('images/ilustrasi-cekdulu.png') }}" alt="Maskot CekDulu">

    {{-- FORM USERNAME: dikirim ke fungsi saveUsername() di controller --}}
    <form class="step" method="POST" action="{{ route('username.post') }}" novalidate>
        {{-- Token keamanan Laravel (wajib di setiap form POST) --}}
        @csrf
        <h1>Buat Username Kamu</h1>
        <p>Gunakan nama panggilan yang mudah diingat, Seperti Mas Amba, Ayah Udin Atau Kakek Udin.</p>

        {{-- Kolom username. maxlength="20" = browser membatasi maksimal 20 huruf
             old('username', session('username')) = isi kolom otomatis terisi username lama
             kalau user pernah mengisi / form gagal --}}
        <input type="text" name="username" value="{{ old('username', session('username')) }}"
               placeholder="Masukkan Username" maxlength="20"
               class="{{ $errors->has('username') ? 'invalid' : '' }}">
        {{-- Pesan error username (misal: minimal 3 karakter) --}}
        <div class="error">{{ $errors->first('username') }}</div>

        {{-- Dua tombol: Kembali (ke login) dan Lanjut (kirim form) --}}
        <div class="row">
            <a class="btn" href="{{ route('login') }}">&lt; Kembali</a>
            <button type="submit" class="btn primary">Lanjut &gt;</button>
        </div>
    </form>
</main>
@endsection