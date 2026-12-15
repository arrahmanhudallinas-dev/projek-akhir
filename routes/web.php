<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Admin\LearningAnalyticsController;
use App\Models\User;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;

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
// PLAY PAY - KHUSUS PLAYER
// ==============================

Route::middleware(['auth', 'player'])->group(function () {

    // Halaman utama Play
    Route::get('/play', [PlayController::class, 'index'])
        ->name('play.index');

    // Halaman Chapter
    Route::get('/play/{category:slug}', [PlayController::class, 'chapters'])
        ->name('play.chapters');

    // Halaman instruksi
    Route::get(
        '/play/{category:slug}/chapter/{chapter}/instructions',
        [QuizController::class, 'instructions']
    )->name('play.instructions');

    // Memulai kuis
    Route::post(
        '/play/{category:slug}/chapter/{chapter}/start',
        [QuizController::class, 'start']
    )->name('play.start');

    // Halaman pengerjaan kuis
    Route::get(
        '/play/{category:slug}/quiz/{attempt}',
        [QuizController::class, 'show']
    )->name('play.quiz');
    // Menampilkan hasil akhir kuis
    Route::get('/play/{category:slug}/result/{attempt}', [QuizController::class, 'result'])
    ->name('play.result');
    Route::get(
        '/play/{category:slug}/result/{attempt}/pdf',
        [QuizController::class, 'downloadResultPdf']
    )->whereNumber('attempt')
    ->name('play.result.pdf');

    // Mengirim jawaban
    Route::post(
        '/play/{category:slug}/quiz/{attempt}/answer',
        [QuizController::class, 'answer']
    )->name('play.answer');

});



// ==============================
// DASHBOARD ADMIN
// ==============================

Route::middleware(['auth', 'admin'])->get('/admin/dashboard', function () {

    return view('admin.dashboard', [
        'totalPlayer' => User::where('role', 'player')->count(),
        'totalAdmin' => User::where('role', 'admin')->count(),
    ]);

})->name('admin.dashboard');
// Halaman analisis pembelajaran
Route::middleware(['auth', 'admin'])->get(
    '/admin/analytics',
    [LearningAnalyticsController::class, 'index']
)->name('admin.analytics');
Route::middleware(['auth', 'admin'])->get(
    '/admin/analytics/pdf',
    [LearningAnalyticsController::class, 'exportPdf']
)->name('admin.analytics.pdf');

// Menampilkan riwayat bermain pemain
Route::middleware(['auth', 'admin'])->get(
    '/admin/analytics/players/{user}',
    [LearningAnalyticsController::class, 'player']
)->whereNumber('user')->name('admin.analytics.players.show');
// Menampilkan detail pengerjaan kuis
Route::middleware(['auth', 'admin'])->get(
    '/admin/analytics/attempts/{attempt}',
    [LearningAnalyticsController::class, 'attempt']
)->whereNumber('attempt')->name('admin.analytics.attempts.show');


Route::post('/kontak', [ContactMessageController::class, 'store'])
    ->name('contact.store');


Route::get(
    '/admin/contact-messages',
    [AdminContactMessageController::class, 'index']
)->middleware(['auth', 'admin'])
 ->name('admin.contact-messages.index');
 Route::patch(
    '/admin/contact-messages/{message}/read',
    [AdminContactMessageController::class, 'markAsRead']
)->middleware(['auth', 'admin'])
 ->name('admin.contact-messages.read');