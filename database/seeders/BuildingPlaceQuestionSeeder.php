<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingPlaceQuestionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Mengambil chapter Bangunan dan Tempat pada kategori Gambar.
            $chapter = Chapter::where('slug', 'bangunan-dan-tempat')
                ->whereHas('mediaCategory', function ($query) {
                    $query->where('slug', 'gambar');
                })
                ->firstOrFail();

            // Nama file gambar mengikuti konvensi:
            // bangunan_asli_1.jpg sampai bangunan_asli_10.jpg
            // bangunan_ai_1.jpg sampai bangunan_ai_10.jpg
            $questions = [
                [
                    'sort_order' => 1,
                    'question_text' => 'Manakah gambar bangunan yang merupakan hasil buatan AI?',
                    'explanation' => 'Gambar AI dibuat menggunakan teknologi kecerdasan buatan. Perhatikan kesesuaian bentuk bangunan, jendela, pintu, garis perspektif, bayangan, dan detail di sekitarnya. Namun, tampilan saja belum cukup untuk memastikan keaslian; periksa juga sumber dan konteks gambar.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar bangunan',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_1.jpg',
                            'alt' => 'Gambar bangunan hasil AI nomor 1',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar bangunan',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_1.jpg',
                            'alt' => 'Foto bangunan asli nomor 1',
                        ],
                    ],
                ],
                [
                    'sort_order' => 2,
                    'question_text' => 'Manakah gambar yang menunjukkan tempat yang benar-benar ada?',
                    'explanation' => 'Foto tempat asli diambil dari lokasi nyata. Untuk menilainya, amati detail lingkungan, hubungan antarbenda, pencahayaan, dan perspektif. Tetap periksa sumber gambar karena gambar AI juga dapat terlihat realistis.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar rumah',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_2.jpg',
                            'alt' => 'Foto tempat asli nomor 2',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar rumah',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_2.jpg',
                            'alt' => 'Gambar tempat hasil AI nomor 2',
                        ],
                    ],
                ],
                [
                    'sort_order' => 3,
                    'question_text' => 'Dari kedua gambar, manakah yang dibuat menggunakan AI?',
                    'explanation' => 'Gambar AI dapat memiliki detail yang kurang konsisten, misalnya susunan jendela, bentuk pagar, atau garis bangunan. Akan tetapi, ciri tersebut bukan bukti pasti. Periksa sumber dan informasi pendukung sebelum mengambil kesimpulan.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar rumah',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_3.jpg',
                            'alt' => 'Foto bangunan asli nomor 3',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar rumah',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_3.jpg',
                            'alt' => 'Gambar bangunan hasil AI nomor 3',
                        ],
                    ],
                ],
                [
                    'sort_order' => 4,
                    'question_text' => 'Manakah yang merupakan foto asli sebuah bangunan?',
                    'explanation' => 'Foto asli merekam bangunan yang ada di dunia nyata. Perhatikan hubungan antara bangunan dan lingkungan, seperti bayangan, jalan, pepohonan, serta sudut pengambilan gambar. Sumber foto tetap menjadi informasi penting untuk memeriksa keasliannya.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar rumah',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_4.jpg',
                            'alt' => 'Gambar bangunan hasil AI nomor 4',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar rumah',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_4.jpg',
                            'alt' => 'Foto bangunan asli nomor 4',
                        ],
                    ],
                ],
                [
                    'sort_order' => 5,
                    'question_text' => 'Manakah gambar tempat yang paling tepat dikenali sebagai hasil AI?',
                    'explanation' => 'Gambar AI dihasilkan secara digital. Perhatikan apakah detail bangunan, papan nama, jendela, dan benda di sekitarnya terlihat konsisten. Jangan hanya mengandalkan satu kejanggalan; cek juga sumber gambar.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar bangunan',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_5.jpg',
                            'alt' => 'Gambar tempat hasil AI nomor 5',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar bangunan',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_5.jpg',
                            'alt' => 'Foto tempat asli nomor 5',
                        ],
                    ],
                ],
                [
                    'sort_order' => 6,
                    'question_text' => 'Manakah gambar jembatan yang berasal dari lokasi nyata?',
                    'explanation' => 'Foto asli menunjukkan lokasi yang benar-benar ada. Amati bentuk jembatan, sambungan struktur, pantulan air, bayangan, dan lingkungan sekitarnya. Untuk memastikan, cocokkan dengan sumber atau informasi lokasi yang dapat dipercaya.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar bangunan',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_6.jpg',
                            'alt' => 'Foto jembatan asli nomor 6',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar bangunan',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_6.jpg',
                            'alt' => 'Gambar jembatan hasil AI nomor 6',
                        ],
                    ],
                ],
                [
                    'sort_order' => 7,
                    'question_text' => 'Coba amati kedua gambar. Manakah yang merupakan bangunan hasil AI?',
                    'explanation' => 'Bangunan hasil AI terkadang memiliki detail yang tidak seragam, seperti bentuk atap, jumlah jendela, atau garis dinding. Namun, foto asli juga bisa memiliki distorsi karena sudut kamera. Periksa konteks dan sumber gambar.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar bangunan',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_7.jpg',
                            'alt' => 'Gambar bangunan hasil AI nomor 7',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar bangunan',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_7.jpg',
                            'alt' => 'Foto bangunan asli nomor 7',
                        ],
                    ],
                ],
                [
                    'sort_order' => 8,
                    'question_text' => 'Manakah gambar taman yang merupakan foto dari tempat sebenarnya?',
                    'explanation' => 'Foto taman asli diambil dari tempat nyata. Perhatikan hubungan pepohonan, jalan setapak, bangku, cahaya, dan bayangan. Meski begitu, pemeriksaan sumber dan konteks tetap diperlukan untuk memastikan keaslian.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar bangunan',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_8.jpg',
                            'alt' => 'Gambar taman hasil AI nomor 8',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar bangunan',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_8.jpg',
                            'alt' => 'Foto taman asli nomor 8',
                        ],
                    ],
                ],
                [
                    'sort_order' => 9,
                    'question_text' => 'Dari kedua gambar bangunan berikut, manakah yang dibuat dengan AI?',
                    'explanation' => 'Teknologi AI dapat menghasilkan gambar gedung yang tampak meyakinkan. Periksa detail berulang, perspektif, pantulan kaca, dan keteraturan bentuk. Ciri visual hanya petunjuk awal, bukan bukti tunggal.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar gedung',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_9.jpg',
                            'alt' => 'Foto gedung asli nomor 9',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar gedung',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_9.jpg',
                            'alt' => 'Gambar gedung hasil AI nomor 9',
                        ],
                    ],
                ],
                [
                    'sort_order' => 10,
                    'question_text' => 'Manakah gambar yang menampilkan tempat nyata, bukan gambar buatan AI?',
                    'explanation' => 'Tempat nyata dapat dikenali melalui foto yang berasal dari lokasi sebenarnya. Amati detail objek dan lingkungan secara menyeluruh, lalu periksa sumber, keterangan lokasi, serta informasi pendukungnya.',
                    'options' => [
                        [
                            'key' => 'A',
                            'text' => 'Gambar tempat',
                            'correct' => true,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_asli_10.jpg',
                            'alt' => 'Foto tempat asli nomor 10',
                        ],
                        [
                            'key' => 'B',
                            'text' => 'Gambar tempat',
                            'correct' => false,
                            'asset' => 'media/quiz/gambar/bangunan/bangunan_ai_10.jpg',
                            'alt' => 'Gambar tempat hasil AI nomor 10',
                        ],
                    ],
                ],
            ];

            foreach ($questions as $item) {
                $question = $chapter->questions()->updateOrCreate(
                    ['sort_order' => $item['sort_order']],
                    [
                        'question_text' => $item['question_text'],
                        'explanation' => $item['explanation'],
                        'difficulty' => 'mudah',
                        'is_active' => true,
                    ]
                );

                $allowedKeys = array_column($item['options'], 'key');

                $question->options()
                    ->whereNotIn('option_key', $allowedKeys)
                    ->delete();

                foreach ($item['options'] as $index => $optionData) {
                    $option = $question->options()->updateOrCreate(
                        ['option_key' => $optionData['key']],
                        [
                            'option_text' => $optionData['text'],
                            'is_correct' => $optionData['correct'],
                            'sort_order' => $index + 1,
                        ]
                    );

                    $option->assets()->updateOrCreate(
                        ['asset_type' => 'image'],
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

            // Menonaktifkan soal lama di chapter ini yang tidak ada dalam daftar.
            $activeSortOrders = array_column($questions, 'sort_order');

            $chapter->questions()
                ->whereNotIn('sort_order', $activeSortOrders)
                ->update(['is_active' => false]);
        });
    }
}
