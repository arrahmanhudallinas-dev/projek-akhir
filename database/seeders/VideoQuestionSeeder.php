<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideoQuestionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Mengambil Chapter Hewan pada kategori Video
            $chapter = Chapter::where('slug', 'hewan')
                ->whereHas('mediaCategory', function ($query) {
                    $query->where('slug', 'video');
                })
                ->firstOrFail();

            // Dua soal percobaan menggunakan dua video
            $questions = [

                [
                    'sort_order' => 1,
                    'question_text' =>
                        'Apakah video hewan berikut merupakan hasil buatan AI?',

                    'explanation' =>
                        'Video ini merupakan contoh video yang dibuat menggunakan AI. Untuk memeriksa keaslian video, perhatikan gerakan, konteks, dan sumber videonya. Ciri visual saja tidak selalu cukup untuk memastikan keaslian.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_1.mp4',
                    'alt' => 'Video hewan hasil AI',
                    'correct' => 'A',
                ],

                [
                    'sort_order' => 2,
                    'question_text' =>
                        'Apakah video hewan berikut merupakan rekaman asli?',

                    'explanation' =>
                        'Video ini merupakan rekaman asli dari hewan nyata. Perhatikan bahwa pemeriksaan keaslian sebaiknya juga mempertimbangkan sumber dan konteks video, bukan hanya tampilannya.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_2.mp4',
                    'alt' => 'Video rekaman hewan ai',
                    'correct' => 'A',
                ],
                // SOAL 3 — AI
                [
                    'sort_order' => 3,
                    'question_text' =>
                        'Perhatikan video berikut. Apakah video tersebut dibuat menggunakan kecerdasan buatan?',

                    'explanation' =>
                        'Hebat! Video ini merupakan hasil buatan AI. Teknologi AI dapat menghasilkan video yang terlihat realistis. Karena itu, jangan hanya mengandalkan tampilan, tetapi perhatikan juga asal-usul dan informasi pendukungnya.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_3.mp4',
                    'alt' => 'Video hewan hasil AI',
                    'correct' => 'A',
                ],

                // SOAL 4 — ASLI
                [
                    'sort_order' => 4,
                    'question_text' =>
                        'Menurut kamu, apakah video berikut merupakan rekaman hewan sungguhan?',

                    'explanation' =>
                        'Benar! Video ini merupakan rekaman asli. Rekaman nyata berasal dari kejadian yang benar-benar berlangsung. Sumber video tetap perlu diperiksa untuk memastikan konteksnya.',

                    'video' => 'media/quiz/video/hewan/hewan_asli_2.mp4',
                    'alt' => 'Video rekaman hewan asli',
                    'correct' => 'B',
                ],

                // SOAL 5 — ASLI
                [
                    'sort_order' => 5,
                    'question_text' =>
                        'Apakah video yang sedang kamu tonton merupakan video asli atau hasil AI?',

                    'explanation' =>
                        'Bagus! Video ini merupakan rekaman asli. Perhatikan bahwa video asli dapat memiliki kualitas dan pencahayaan yang beragam. Kualitas gambar yang baik tidak otomatis berarti video dibuat oleh AI.',

                    'video' => 'media/quiz/video/hewan/hewan_asli_3.mp4',
                    'alt' => 'Video rekaman hewan asli',
                    'correct' => 'B',
                ],

                // SOAL 6 — AI
                [
                    'sort_order' => 6,
                    'question_text' =>
                        'Apakah video hewan berikut dibuat menggunakan teknologi AI?',

                    'explanation' =>
                        'Tepat! Video ini merupakan hasil generasi AI. Video AI dapat menampilkan objek dan gerakan yang menyerupai rekaman nyata. Periksa juga sumber video dan konteks pembuatannya.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_4.mp4',
                    'alt' => 'Video hewan hasil AI',
                    'correct' => 'A',
                ],

                // SOAL 7 — ASLI
                [
                    'sort_order' => 7,
                    'question_text' =>
                        'Coba amati video berikut. Apakah ini merupakan rekaman asli dari hewan?',

                    'explanation' =>
                        'Hebat! Video ini merupakan rekaman asli. Untuk mengenali media asli, perhatikan konteks dan sumber rekamannya. Jangan mengambil kesimpulan hanya berdasarkan satu ciri visual.',

                    'video' => 'media/quiz/video/hewan/hewan_asli_4.mp4',
                    'alt' => 'Video rekaman hewan asli',
                    'correct' => 'B',
                ],

                // SOAL 8 — AI
                [
                    'sort_order' => 8,
                    'question_text' =>
                        'Menurut kamu, apakah adegan hewan dalam video ini dihasilkan oleh AI?',

                    'explanation' =>
                        'Benar! Video ini dibuat menggunakan AI. Teknologi generatif mampu membuat adegan bergerak yang menyerupai dunia nyata. Selalu periksa sumber dan informasi pendukung sebelum mempercayai sebuah video.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_5.mp4',
                    'alt' => 'Video hewan hasil AI',
                    'correct' => 'A',
                ],

                // SOAL 9 — ASLI
                [
                    'sort_order' => 9,
                    'question_text' =>
                        'Apakah video berikut merupakan dokumentasi hewan yang benar-benar ada?',

                    'explanation' =>
                        'Tepat! Video ini merupakan rekaman asli. Dokumentasi nyata merekam objek atau kejadian yang benar-benar ada. Sumber, tanggal, dan konteks dapat membantu memeriksa keasliannya.',

                    'video' => 'media/quiz/video/hewan/hewan_asli_5.mp4',
                    'alt' => 'Video rekaman hewan asli',
                    'correct' => 'B',
                ],

                // SOAL 10 — AI
                [
                    'sort_order' => 10,
                    'question_text' =>
                        'Setelah mengamati video terakhir ini, apakah menurut kamu video tersebut merupakan hasil buatan AI?',

                    'explanation' =>
                        'Luar biasa! Video ini merupakan hasil buatan AI. Ingat, video AI bisa terlihat sangat nyata. Untuk memeriksa keasliannya, perhatikan sumber, konteks, dan informasi pendukung, bukan hanya penampilan visual.',

                    'video' => 'media/quiz/video/hewan/hewan_ai_5.mp4',
                    'alt' => 'Video hewan hasil AI',
                    'correct' => 'A',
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

                // Membuat dua pilihan: AI dan ASLI
                $options = [
                    [
                        'key' => 'A',
                        'text' => 'AI',
                        'correct' => $item['correct'] === 'A',
                    ],
                    [
                        'key' => 'B',
                        'text' => 'ASLI',
                        'correct' => $item['correct'] === 'B',
                    ],
                ];

                foreach ($options as $index => $optionData) {

                    $question->options()->updateOrCreate(
                        [
                            'option_key' => $optionData['key'],
                        ],
                        [
                            'option_text' => $optionData['text'],
                            'is_correct' => $optionData['correct'],
                            'sort_order' => $index + 1,
                        ]
                    );
                }

                // Menyimpan video langsung ke soal
                $question->assets()->updateOrCreate(
                    [
                        'asset_type' => 'video',
                    ],
                    [
                        'question_option_id' => null,
                        'asset_url' => $item['video'],
                        'mime_type' => 'video/mp4',
                        'alt_text' => $item['alt'],
                        'caption' => null,
                        'sort_order' => 1,
                    ]
                );
            }

            // Menonaktifkan soal lama di luar daftar percobaan
            $activeSortOrders = array_column($questions, 'sort_order');

            $chapter->questions()
                ->whereNotIn('sort_order', $activeSortOrders)
                ->update(['is_active' => false]);
        });
    }
}
