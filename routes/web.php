<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
})->name('home');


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

Route::post(
    '/play/{category:slug}/quiz/{attempt}/answer',
    [QuizController::class, 'answer']
)->name('play.answer');
