<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\QuizAttempt;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class LearningAnalyticsController extends Controller
{
    // Menampilkan analisis pembelajaran seluruh pemain
    public function index(): View
    {
        // Mengambil ringkasan seluruh percobaan yang sudah selesai
        $summary = DB::table('quiz_attempts')
            ->where('status', 'completed')
            ->selectRaw('COUNT(*) as total_attempts')
            ->selectRaw('COALESCE(AVG(score), 0) as average_score')
            ->selectRaw('COALESCE(SUM(correct_answers), 0) as total_correct')
            ->selectRaw('COALESCE(SUM(wrong_answers), 0) as total_wrong')
            ->first();

        // Mengambil performa setiap pemain
        $players = DB::table('users as u')
            ->leftJoin('quiz_attempts as qa', function ($join) {
                $join->on('qa.user_id', '=', 'u.id')
                    ->where('qa.status', '=', 'completed');
            })
            ->where('u.role', 'player')
            ->groupBy('u.id', 'u.name', 'u.email')
            ->select(
                'u.id',
                'u.name',
                'u.email'
            )
            ->selectRaw('COUNT(qa.id) as total_attempts')
            ->selectRaw('COALESCE(ROUND(AVG(qa.score), 1), 0) as average_score')
            ->selectRaw('COALESCE(SUM(qa.correct_answers), 0) as total_correct')
            ->selectRaw('COALESCE(SUM(qa.wrong_answers), 0) as total_wrong')
            ->orderByDesc('average_score')
            ->get();

        return view('admin.analytics', compact(
            'summary',
            'players'
        ));
    }

    // Mengunduh laporan analisis seluruh pemain dalam PDF
    public function exportPdf()
    {
        // Mengambil ringkasan seluruh percobaan yang selesai
        $summary = DB::table('quiz_attempts')
            ->where('status', 'completed')
            ->selectRaw('COUNT(*) as total_attempts')
            ->selectRaw('COALESCE(AVG(score), 0) as average_score')
            ->selectRaw('COALESCE(SUM(correct_answers), 0) as total_correct')
            ->selectRaw('COALESCE(SUM(wrong_answers), 0) as total_wrong')
            ->first();

        // Mengambil performa setiap pemain
        $players = DB::table('users as u')
            ->leftJoin('quiz_attempts as qa', function ($join) {
                $join->on('qa.user_id', '=', 'u.id')
                    ->where('qa.status', '=', 'completed');
            })
            ->where('u.role', 'player')
            ->groupBy('u.id', 'u.name', 'u.email')
            ->select('u.id', 'u.name', 'u.email')
            ->selectRaw('COUNT(qa.id) as total_attempts')
            ->selectRaw('COALESCE(ROUND(AVG(qa.score), 1), 0) as average_score')
            ->selectRaw('COALESCE(SUM(qa.correct_answers), 0) as total_correct')
            ->selectRaw('COALESCE(SUM(qa.wrong_answers), 0) as total_wrong')
            ->orderByDesc('average_score')
            ->get();

        // Membuat dokumen PDF
        $pdf = Pdf::loadView('admin.analytics-pdf', [
            'summary' => $summary,
            'players' => $players,
        ])->setPaper('a4', 'landscape');

        // Mengunduh file PDF
        return $pdf->download(
            'laporan-analisis-cekdulu-' . now()->format('Y-m-d') . '.pdf'
        );
    }


    // Menampilkan riwayat seluruh percobaan seorang pemain
    public function player(User $user): View
    {
        // Hanya akun player yang boleh ditampilkan
        abort_unless($user->role === 'player', 404);

        // Ringkasan performa pemain
        $summary = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->selectRaw('COUNT(*) as total_attempts')
            ->selectRaw('COALESCE(AVG(score), 0) as average_score')
            ->selectRaw('COALESCE(SUM(correct_answers), 0) as total_correct')
            ->selectRaw('COALESCE(SUM(wrong_answers), 0) as total_wrong')
            ->first();

        // Riwayat chapter yang pernah dikerjakan
        $attempts = DB::table('quiz_attempts as qa')
            ->join('chapters as c', 'c.id', '=', 'qa.chapter_id')
            ->join('media_categories as mc', 'mc.id', '=', 'c.media_category_id')
            ->where('qa.user_id', $user->id)
            ->where('qa.status', 'completed')
            ->select(
                'qa.id',
                'qa.score',
                'qa.correct_answers',
                'qa.wrong_answers',
                'qa.total_questions',
                'qa.started_at',
                'qa.completed_at',
                'c.name as chapter_name',
                'c.chapter_number',
                'mc.name as category_name'
            )
            ->orderByDesc('qa.completed_at')
            ->get();

        return view('admin.player-history', compact(
            'user',
            'summary',
            'attempts'
        ));
    }
        // Menampilkan detail jawaban dalam satu percobaan kuis
    public function attempt(QuizAttempt $attempt): View
    {
        // Hanya menampilAkan percobaan yang sudah selesai
        abort_unless($attempt->status === 'completed', 404);

        // Mengambil chapter, kategori, soal, dan pilihan jawaban
        $attempt->load([
            'chapter.mediaCategory',
            'quizAnswers.question.options.assets',
        ]);

        // Mengambil nama pemain
        $userName = DB::table('users')
            ->where('id', $attempt->user_id)
            ->value('name') ?? 'Pemain';

        // Mengurutkan jawaban berdasarkan urutan soal
        $answers = $attempt->quizAnswers
            ->sortBy(function ($answer) {
                return $answer->question->sort_order;
            })
            ->values();

        return view('admin.attempt-detail', compact(
            'attempt',
            'answers',
            'userName'
        ));
    }
}
