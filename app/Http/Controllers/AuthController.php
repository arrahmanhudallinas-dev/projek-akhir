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

        // Memeriksa email dan password
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        // Memperbarui session setelah login
        $request->session()->regenerate();

        // Mengambil data pengguna yang berhasil login
        $user = Auth::user();

        // Jika akun Admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika akun Player
        return redirect()->intended(route('play.index'));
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

        return redirect()->route('play.index')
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

        return redirect()->route('login');
    }
}
