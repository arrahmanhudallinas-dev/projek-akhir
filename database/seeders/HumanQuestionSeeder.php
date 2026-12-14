<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HumanQuestionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $chapter = Chapter::where('slug', 'manusia')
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
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_1.png',
                            'alt' => 'Foto manusia asli',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_1.png',
                            'alt' => 'Gambar manusia AI',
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
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_2.jpeg',
                            'alt' => 'Gambar manusia asli kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_2.png',
                            'alt' => 'Foto manusia AI kedua',
                        ],
                    ],
                ],
                // SOAL 3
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
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_3.png',
                            'alt' => 'Gambar manusia AI kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_3.png',
                            'alt' => 'Foto manusia asli kedua',
                        ],
                    ],
                ],
                // SOAL 4
                [
                    'sort_order' => 4,
                    'question_text' =>
                        'Manakah gambar yang merupakan foto asli?',

                    'explanation' =>
                        'Bagus! Foto asli berasal dari kejadian atau objek yang benar-benar ada, sedangkan gambar AI dibuat menggunakan sistem kecerdasan buatan. Meski begitu, tampilan visual saja tidak selalu cukup untuk memastikannya. Periksa sumber, konteks, dan informasi pendukungnya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_4.png',
                            'alt' => 'Gambar manusia AI kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_4.jpg',
                            'alt' => 'Foto manusia asli kedua',
                        ],
                    ],
                ],
                // SOAL 5
                [
                    'sort_order' => 5,
                    'question_text' =>
                        'Manakah gambar yang merupakan foto ai?',

                    'explanation' =>
                        'Bagus! Foto asli berasal dari kejadian atau objek yang benar-benar ada, sedangkan gambar AI dibuat menggunakan sistem kecerdasan buatan. Meski begitu, tampilan visual saja tidak selalu cukup untuk memastikannya. Periksa sumber, konteks, dan informasi pendukungnya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_5.png',
                            'alt' => 'Gambar manusia AI kedua',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_5.jpg',
                            'alt' => 'Foto manusia asli kedua',
                        ],
                    ],
                ],


                // SOAL 6
                [
                    'sort_order' => 6,
                    'question_text' => 'Manakah gambar yang merupakan foto manusia asli?',

                    'explanation' =>
                        'Tepat! Foto asli merupakan gambar yang berasal dari objek nyata. Gambar AI dihasilkan oleh sistem kecerdasan buatan. Jangan hanya mengandalkan tampilan, tetapi perhatikan juga sumber gambar.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_6.png',
                            'alt' => 'Foto manusia asli',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_6.png',
                            'alt' => 'Gambar manusia hasil AI',
                        ],
                    ],
                ],

                // SOAL 7
                [
                    'sort_order' => 7,
                    'question_text' => 'Coba perhatikan kedua gambar! Manakah yang dibuat menggunakan AI?',

                    'explanation' =>
                        'Bagus! Gambar AI dibuat melalui teknologi kecerdasan buatan. Foto asli berasal dari objek atau kejadian yang benar-benar ada. Perhatikan detail dan informasi pendukung untuk membantu mengenalinya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_7.png',
                            'alt' => 'Gambar manusia hasil AI',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_7.jpg',
                            'alt' => 'Foto manusia asli',
                        ],
                    ],
                ],

                // SOAL 8
                [
                    'sort_order' => 8,
                    'question_text' => 'Menurut kamu, manakah foto yang menampilkan manusia asli?',

                    'explanation' =>
                        'Hebat! Foto manusia asli menampilkan orang yang benar-benar ada. Sementara itu, gambar manusia AI dihasilkan secara digital menggunakan teknologi kecerdasan buatan. Selalu periksa sumber dan konteks gambar agar tidak mudah salah mengenali.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_8.png',
                            'alt' => 'Foto manusia asli',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_8.png',
                            'alt' => 'Gambar manusia hasil AI',
                        ],
                    ],
                ],

                // SOAL 9
                [
                    'sort_order' => 9,
                    'question_text' => 'Dari kedua gambar tersebut, manakah yang merupakan gambar buatan AI?',

                    'explanation' =>
                        'Benar! Gambar AI dihasilkan menggunakan teknologi kecerdasan buatan, sedangkan foto asli menangkap objek nyata. Ingat, gambar yang terlihat realistis belum tentu merupakan foto asli.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_9.png',
                            'alt' => 'Gambar manusia hasil AI',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_9.png',
                            'alt' => 'Foto manusia asli',
                        ],
                    ],
                ],

                // SOAL 10
                [
                    'sort_order' => 10,
                    'question_text' => 'Manakah di antara kedua gambar berikut yang merupakan foto asli?',

                    'explanation' =>
                        'Luar biasa! Foto asli berasal dari objek atau kejadian nyata, sedangkan gambar AI dihasilkan oleh kecerdasan buatan. Untuk memastikan keaslian gambar, perhatikan konteks, sumber, dan informasi pendukungnya.',

                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar pertama',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/manusia/manusia_asli_10.png',
                            'alt' => 'Foto manusia asli',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar kedua',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/manusia/manusia_ai_10.png',
                            'alt' => 'Gambar manusia hasil AI',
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
                            'mime_type' => str_ends_with(strtolower($optionData['asset']), '.png') ? 'image/png' : 'image/jpeg',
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
