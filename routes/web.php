<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
})->name('home');
// Halaman instruksi sebelum mengerjakan kuis
Route::get(
    '/play/{category:slug}/chapter/{chapter}/instructions',
    [QuizController::class, 'instructions']
)->name('play.instructions');
