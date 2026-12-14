<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==============================
    // LOGIN AMBA
    // ==============================

    public function loginForm()
    {
        return view('login');
    }

    
    
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Periksa role pengguna
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin!');
        }

        if (Auth::user()->role === 'player') {
            return redirect()->intended(route('home'))
                ->with('success', 'Berhasil masuk ke CekDulu!');
        }

        // Jika role tidak dikenali
        Auth::logout();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
    }


    // ==============================
    // DAFTAR
    // ==============================

    public function registerForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'player',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Akun berhasil dibuat!');
    }


    // ==============================
    // USERNAME LAMA HALIK
    // ==============================

    public function usernameForm()
    {
        return view('username');
    }

    public function saveUsername(Request $request)
    {
        $request->validate([
            'username' => ['required', 'min:3', 'max:20'],
        ]);

        $request->session()->put('username', $request->username);

        return redirect()->route('home');
    }


    // ==============================
    // MATERI
    // ==============================

    public function materi()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('materi', [
            'username' => Auth::user()->name
        ]);
    }


    // ==============================
    // LOGOUT
    // ==============================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
