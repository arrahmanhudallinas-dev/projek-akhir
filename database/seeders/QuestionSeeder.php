<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionAsset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $chapter = Chapter::where('slug', 'hewan')
                ->whereHas('mediaCategory', function ($query) {
                    $query->where('slug', 'gambar');
                })
                ->firstOrFail();

            // Membuat atau memperbarui soal pertama
            $question = Question::updateOrCreate(
                [
                    'chapter_id' => $chapter->id,
                    'sort_order' => 1,
                ],
                [
                    'question_text' =>
                        'Perhatikan kedua gambar hewan berikut. Manakah gambar yang merupakan hasil buatan AI?',

                    'explanation' =>
                        'Hebat! Kamu sudah mencoba membandingkan dua gambar. Untuk mengenali gambar AI, perhatikan konsistensi bentuk objek, tekstur, pencahayaan, bayangan, dan kesesuaian detail. Namun, jangan langsung menyimpulkan hanya dari satu kejanggalan. Gambar AI dapat terlihat realistis, sedangkan foto asli juga bisa memiliki detail yang tidak biasa. Periksa juga sumber dan konteks gambarnya.',

                    'difficulty' => 'mudah',
                    'is_active' => true,
                ]
            );

            // Menonaktifkan dua soal contoh lama lainnya
            $chapter->questions()
                ->where('id', '!=', $question->id)
                ->update(['is_active' => false]);

            // Menghapus pilihan lama C dan D
            QuestionOption::where('question_id', $question->id)
                ->whereNotIn('option_key', ['A', 'B'])
                ->delete();

            // Pilihan A
            $optionA = QuestionOption::updateOrCreate(
                [
                    'question_id' => $question->id,
                    'option_key' => 'A',
                ],
                [
                    'option_text' => 'Gambar pertama',
                    'is_correct' => false,
                    'sort_order' => 1,
                ]
            );

            // Pilihan B
            $optionB = QuestionOption::updateOrCreate(
                [
                    'question_id' => $question->id,
                    'option_key' => 'B',
                ],
                [
                    'option_text' => 'Gambar kedua',
                    'is_correct' => true,
                    'sort_order' => 2,
                ]
            );

            // Media pilihan A: foto asli
            QuestionAsset::updateOrCreate(
                [
                    'question_option_id' => $optionA->id,
                    'asset_type' => 'image',
                ],
                [
                    'question_id' => $question->id,
                    'asset_url' => 'media/quiz/gambar/hewan/hewan_asli.jpg',
                    'mime_type' => 'image/jpeg',
                    'alt_text' => 'Foto hewan asli',
                    'caption' => null,
                    'sort_order' => 1,
                ]
            );

            // Media pilihan B: gambar AI
            QuestionAsset::updateOrCreate(
                [
                    'question_option_id' => $optionB->id,
                    'asset_type' => 'image',
                ],
                [
                    'question_id' => $question->id,
                    'asset_url' => 'media/quiz/gambar/hewan/hewan_ai.jpg',
                    'mime_type' => 'image/jpeg',
                    'alt_text' => 'Gambar hewan buatan AI',
                    'caption' => null,
                    'sort_order' => 1,
                ]
            );
        });
    }
}