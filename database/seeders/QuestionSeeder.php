<?php

namespace Database\Seeders;

use App\Models\Chapter;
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

            $questions = [

                // SOAL 1
                [
                    'sort_order' => 1,
                    'question_text' =>
                        'Manakah gambar yang merupakan hasil buatan AI?',

                    'explanation' =>
                        'Hebat! Untuk mengenali gambar AI, perhatikan konsistensi bentuk objek, tekstur, pencahayaan, bayangan, dan kesesuaian detail. Namun, jangan menyimpulkan hanya dari satu kejanggalan. Periksa juga sumber dan konteks gambar.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/hewan/hewan_asli.jpg',
                            'alt' => 'Foto hewan asli',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/hewan/hewan_ai.jpg',
                            'alt' => 'Gambar hewan AI',
                        ],
                    ],
                ],

                // SOAL 2
                [
                    'sort_order' => 2,
                    'question_text' =>
                        'Manakah gambar yang merupakan foto asli?',

                    'explanation' =>
                        'Bagus! Foto asli berasal dari kejadian atau objek yang benar-benar ada, sedangkan gambar AI dibuat menggunakan sistem kecerdasan buatan. Meski begitu, tampilan visual saja tidak selalu cukup untuk memastikannya. Periksa sumber, konteks, dan informasi pendukungnya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/hewan/hewan_asli_2.jpg',
                            'alt' => 'Gambar hewan asli kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/hewan/hewan_ai_2.jpg',
                            'alt' => 'Foto hewan AI kedua',
                        ],
                    ],
                ],
                //SOAL 3    
                [
                    'sort_order' => 3,
                    'question_text' =>
                        'Manakah gambar yang merupakan foto asli?',

                    'explanation' =>
                        'Bagus! Foto asli berasal dari kejadian atau objek yang benar-benar ada, sedangkan gambar AI dibuat menggunakan sistem kecerdasan buatan. Meski begitu, tampilan visual saja tidak selalu cukup untuk memastikannya. Periksa sumber, konteks, dan informasi pendukungnya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/hewan/hewan_ai_3.jpg',
                            'alt' => 'Gambar hewan AI kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/hewan/hewan_asli_3.jpg',
                            'alt' => 'Foto hewan asli kedua',
                        ],
                    ],
                ],



            ];

            foreach ($questions as $item) {

                // Membuat atau memperbarui soal
                $question = $chapter->questions()->updateOrCreate(
                    [
                        'sort_order' => $item['sort_order'],
                    ],
                    [
                        'question_text' => $item['question_text'],
                        'explanation' => $item['explanation'],
                        'difficulty' => 'mudah',
                        'is_active' => true,
                    ]
                );

                $allowedKeys = array_column($item['options'], 'key');

                // Memastikan setiap soal hanya memiliki pilihan yang ditentukan
                $question->options()
                    ->whereNotIn('option_key', $allowedKeys)
                    ->delete();

                foreach ($item['options'] as $index => $optionData) {

                    // Membuat atau memperbarui pilihan jawaban
                    $option = $question->options()->updateOrCreate(
                        [
                            'option_key' => $optionData['key'],
                        ],
                        [
                            'option_text' => $optionData['text'],
                            'is_correct' => $optionData['correct'],
                            'sort_order' => $index + 1,
                        ]
                    );

                    // Menghubungkan media dengan pilihan
                    $option->assets()->updateOrCreate(
                        [
                            'asset_type' => 'image',
                        ],
                        [
                            'question_id' => $question->id,
                            'asset_url' => $optionData['asset'],
                            'mime_type' => 'image/jpeg',
                            'alt_text' => $optionData['alt'],
                            'sort_order' => 1,
                        ]
                    );
                }
            }

            // Menonaktifkan soal contoh lama yang tidak termasuk daftar
            $activeSortOrders = array_column($questions, 'sort_order');

            $chapter->questions()
                ->whereNotIn('sort_order', $activeSortOrders)
                ->update(['is_active' => false]);
        });
    }
}
