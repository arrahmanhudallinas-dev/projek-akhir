<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\QuizController;
use App\Models\User;

// ==============================
// HALAMAN UTAMA PAY
// ==============================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// ==============================
// LOGIN DAN USERNAME HALIK
// ==============================

// Menampilkan halaman login
Route::get('/masuk', [AuthController::class, 'loginForm'])
    ->name('login');

// Memproses login
Route::post('/masuk', [AuthController::class, 'login'])
    ->name('login.post');

// ==============================
// REGISTRASI / DAFTAR
// ==============================

// Menampilkan halaman pendaftaran
Route::get('/daftar', [AuthController::class, 'registerForm'])
    ->name('register');

// Memproses pendaftaran
Route::post('/daftar', [AuthController::class, 'register'])
    ->name('register.post');

// Menampilkan halaman username
Route::get('/username', [AuthController::class, 'usernameForm'])
    ->name('username');

// Menyimpan username
Route::post('/username', [AuthController::class, 'saveUsername'])
    ->name('username.post');

// Menampilkan halaman materi
Route::get('/materi', [AuthController::class, 'materi'])
    ->name('materi');

// Proses logout
Route::post('/keluar', [AuthController::class, 'logout'])
    ->name('logout');


// ==============================
// PLAY PAY
// ==============================

// Halaman utama Play
Route::get('/play', [PlayController::class, 'index'])
    ->name('play.index');

// Halaman Chapter
Route::get('/play/{category:slug}', [PlayController::class, 'chapters'])
    ->name('play.chapters');

// Halaman instruksi sebelum mengerjakan kuis
Route::get(
    '/play/{category:slug}/chapter/{chapter}/instructions',
    [QuizController::class, 'instructions']
)->name('play.instructions');

// Memulai percobaan kuis
Route::post(
    '/play/{category:slug}/chapter/{chapter}/start',
    [QuizController::class, 'start']
)->name('play.start');

// Membuka halaman pengerjaan kuis
Route::get(
    '/play/{category:slug}/quiz/{attempt}',
    [QuizController::class, 'show']
)->name('play.quiz');

// Mengirim jawaban kuis
Route::post(
    '/play/{category:slug}/quiz/{attempt}/answer',
    [QuizController::class, 'answer']
)->name('play.answer');


// ==============================
// DASHBOARD ADMIN
// ==============================

Route::middleware('auth')->get('/admin/dashboard', function () {

    // Memastikan hanya Admin yang bisa masuk
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
    }

    return view('admin.dashboard', [
        'totalPlayer' => User::where('role', 'player')->count(),
        'totalAdmin' => User::where('role', 'admin')->count(),
    ]);

})->name('admin.dashboard');
