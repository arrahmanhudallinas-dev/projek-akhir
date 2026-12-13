
@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

<div class="login-page">

    <div class="login-card">

        <!-- BAGIAN KIRI: LOGO DAN ILUSTRASI -->
        <div class="login-illustration">

            {{-- logo PNG CekDulu --}}
            <a href="{{ route('home') }}" class="login-logo">
                <img
                    src="{{ asset('images/Logo.png') }}"
                    alt="Logo CekDulu"
                    class="login-logo-image"
                >
            </a>
            <!-- Logo login -->
            <div class="illustration-image">
                <img
                    src="{{ asset('images/ilustrasiIcon.png') }}"
                    alt="Ilustrasi CekDulu"
                >
            </div>

        </div>


        <!-- BAGIAN KANAN: FORM LOGIN -->
        <div class="login-content">

            <a href="{{ route('home') }}" class="close-login" aria-label="Kembali">
                &times;
            </a>

            <div class="login-form-wrapper">

                <form action="{{ route('login.post') }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="email">
                            <span class="input-icon">✉</span>
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email anda"
                            value="{{ old('email') }}"
                            required
                        >

                        @error('email')
                            <small class="error-message">{{ $message }}</small>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="password">
                            <span class="input-icon">♙</span>
                            Kata Sandi
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                        >

                        @error('password')
                            <small class="error-message">{{ $message }}</small>
                        @enderror

                    </div>


                    <div class="forgot-password">
                        <span>Lupa kata sandi?</span>
                    </div>


                    <button type="submit" class="login-button">
                        <span>⇥</span>
                        Masuk
                    </button>


                    <div class="login-divider">
                        <span></span>
                        <p>atau</p>
                        <span></span>
                    </div>


                    <button type="button" class="google-button" disabled>
                        <span class="google-icon">G</span>
                        Masuk dengan Google
                    </button>


                    <p class="register-text">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar Sekarang</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
