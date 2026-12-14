
@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')

<div class="login-page">

    <div class="login-card">

        <!-- BAGIAN KIRI: LOGO DAN ILUSTRASI -->
        <div class="login-illustration">

            <!-- Logo CekDulu -->
            <a href="{{ route('home') }}" class="login-logo">
                <img
                    src="{{ asset('images/Logo.png') }}"
                    alt="Logo CekDulu"
                    class="login-logo-image"
                >
            </a>

            <!-- logo kiri -->
            <div class="illustration-image">
                <img
                    src="{{ asset('images/ilustrasiIcon.png') }}"
                    alt="Ilustrasi CekDulu"
                >
            </div>

        </div>


        <!-- BAGIAN KANAN: FORM DAFTAR -->
        <div class="login-content">

            <a href="{{ route('home') }}"
               class="close-login"
               aria-label="Kembali">
                &times;
            </a>

            <div class="login-form-wrapper">

                <h2 class="register-heading">Buat Akun</h2>

                <p class="register-description">
                    Bergabung dan mulai belajar bersama CekDulu!
                </p>

                <form action="{{ route('register.post') }}" method="POST">

                    @csrf

                    <!-- NAMA PENGGUNA -->
                    <div class="form-group">
                        <label for="name">Nama Pengguna</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Masukkan nama pengguna"
                            value="{{ old('name') }}"
                            required
                        >

                        @error('name')
                            <small class="error-message">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <!-- EMAIL -->
                    <div class="form-group">
                        <label for="email">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email anda"
                            value="{{ old('email') }}"
                            required
                        >

                        @error('email')
                            <small class="error-message">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <!-- KATA SANDI -->
                    <div class="form-group">
                        <label for="password">Kata Sandi</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                        @error('password')
                            <small class="error-message">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <!-- KONFIRMASI KATA SANDI -->
                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Kata Sandi
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan ulang kata sandi"
                            required
                        >
                    </div>


                    <!-- TOMBOL DAFTAR -->
                    <button type="submit" class="login-button">
                        Daftar Sekarang
                    </button>


                    <!-- LINK KE LOGIN -->
                    <p class="register-text">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Masuk</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
