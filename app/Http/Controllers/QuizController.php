<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\Chapter;
use App\Models\MediaCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    // Menampilkan instruksi sebelum kuis dimulai
    public function instructions(
        MediaCategory $category,
        Chapter $chapter
    ): View {
        abort_unless(
            $category->is_active &&
            $chapter->is_active &&
            $chapter->media_category_id == $category->id,
            404
        );

        $totalQuestions = $chapter->questions()
            ->where('is_active', true)
            ->count();

        return view('play.instructions', compact(
            'category',
            'chapter',
            'totalQuestions'
        ));
    }

    // Memulai percobaan kuis
    public function start(
        MediaCategory $category,
        Chapter $chapter
    ): RedirectResponse {
        abort_unless(
            $category->is_active &&
            $chapter->is_active &&
            $chapter->media_category_id == $category->id,
            404
        );

        $totalQuestions = $chapter->questions()
            ->where('is_active', true)
            ->count();

        if ($totalQuestions === 0) {
            return redirect()
                ->route('play.instructions', [
                    'category' => $category->slug,
                    'chapter' => $chapter->id,
                ])
                ->with('error', 'Belum ada soal untuk chapter ini.');
        }

        $attempt = $chapter->quizAttempts()->create([
            'user_id' => Auth::id(),
            'status' => 'in_progress',
            'total_questions' => $totalQuestions,
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'started_at' => now(),
        ]);

        return redirect()->route('play.quiz', [
            'category' => $category->slug,
            'attempt' => $attempt->id,
        ]);
    }

    // Menampilkan halaman pengerjaan kuis
    public function show(
        MediaCategory $category,
        QuizAttempt $attempt
    ): View {
        abort_unless(
            $category->is_active &&
            $attempt->chapter->media_category_id == $category->id &&
            $attempt->status === 'in_progress',
            404
        );

        // Memeriksa kepemilikan percobaan
        if (Auth::check()) {
            abort_unless(
                (int) $attempt->user_id === (int) Auth::id(),
                404
            );
        } else {
            abort_unless($attempt->user_id === null, 404);
        }

        $chapter = $attempt->chapter;

        // Mengambil soal, pilihan jawaban, dan media
        // Mengambil soal, pilihan jawaban, dan media
        $questions = $chapter->questions()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with([
                // Mengambil media yang terhubung langsung dengan soal
                'assets' => function ($query) {
                    $query->orderBy('sort_order');
                },

                // Mengambil pilihan jawaban beserta media masing-masing
                'options' => function ($query) {
                    $query->select(
                        'id',
                        'question_id',
                        'option_key',
                        'option_text',
                        'sort_order'
                    )
                    ->orderBy('sort_order')
                    ->with([
                        'assets' => function ($assetQuery) {
                            $assetQuery->orderBy('sort_order');
                        }
                    ]);
                },
            ])
            ->get();
        // Mengambil jawaban yang sudah diberikan pemain
        $answers = $attempt->quizAnswers()
            ->get()
            ->keyBy('question_id');

        return view('play.quiz', compact(
            'category',
            'chapter',
            'attempt',
            'questions',
            'answers'
        ));
    }

    // Memeriksa dan menyimpan jawaban pemain
    public function answer(
        Request $request,
        MediaCategory $category,
        QuizAttempt $attempt
    ): RedirectResponse {
        abort_unless(
            $category->is_active &&
            $attempt->chapter->media_category_id == $category->id &&
            $attempt->status === 'in_progress',
            404
        );

        // Memeriksa kepemilikan percobaan
        if (Auth::check()) {
            abort_unless(
                (int) $attempt->user_id === (int) Auth::id(),
                404
            );
        } else {
            abort_unless($attempt->user_id === null, 404);
        }

        $validated = $request->validate([
            'question_id' => [
                'required',
                'integer',
                'exists:questions,id'
            ],
            'selected_option_id' => [
                'required',
                'integer',
                'exists:question_options,id'
            ],
        ]);

        // Memastikan soal berasal dari chapter yang sedang dikerjakan
        $question = $attempt->chapter->questions()
            ->where('is_active', true)
            ->whereKey($validated['question_id'])
            ->firstOrFail();

        // Memastikan pilihan jawaban milik soal tersebut
        $option = $question->options()
            ->whereKey($validated['selected_option_id'])
            ->firstOrFail();

        // Mencegah jawaban ganda
        $existingAnswer = $attempt->quizAnswers()
            ->where('question_id', $question->id)
            ->first();

        if ($existingAnswer) {
            return redirect()->route('play.quiz', [
                'category' => $category->slug,
                'attempt' => $attempt->id,
                'question' => $question->id,
            ]);
        }

        $isCorrect = (bool) $option->is_correct;

        DB::transaction(function () use (
            $attempt,
            $question,
            $option,
            $isCorrect
        ) {
            $attempt->quizAnswers()->create([
                'question_id' => $question->id,
                'selected_option_id' => $option->id,
                'selected_option_text' => $option->option_text,
                'is_correct' => $isCorrect,
                'answered_at' => now(),
            ]);

            if ($isCorrect) {
                $attempt->increment('correct_answers');
            } else {
                $attempt->increment('wrong_answers');
            }
        });

        return redirect()->route('play.quiz', [
            'category' => $category->slug,
            'attempt' => $attempt->id,
            'question' => $question->id,
        ])->with([
            'feedback' => $isCorrect
                ? 'Jawaban kamu benar!'
                : 'Jawaban kamu belum tepat.',
            'explanation' => $question->explanation,
            'is_correct' => $isCorrect,
        ]);
    }
}