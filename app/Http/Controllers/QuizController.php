<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\MediaCategory;
use Illuminate\View\View;

class QuizController extends Controller
{
    // Menampilkan instruksi sebelum kuis dimulai
    public function instructions(
        MediaCategory $category,
        Chapter $chapter
    ): View {
        // Memastikan chapter memang milik kategori yang dipilih
        abort_unless(
            $category->is_active &&
            $chapter->is_active &&
            $chapter->media_category_id == $category->id,
            404
        );

        // Menghitung jumlah soal aktif dalam chapter
        $totalQuestions = $chapter->questions()
            ->where('is_active', true)
            ->count();

        return view('play.instructions', compact(
            'category',
            'chapter',
            'totalQuestions'
        ));
    }
}