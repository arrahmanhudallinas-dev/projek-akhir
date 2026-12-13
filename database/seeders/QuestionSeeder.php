<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil Chapter Hewan dari kategori Gambar
        $chapter = Chapter::where('slug', 'hewan')
            ->whereHas('mediaCategory', function ($query) {
                $query->where('slug', 'gambar');
            })
            ->firstOrFail();

        $questions = [
            [
                'question_text' => 'Ketika melihat foto hewan yang tampak tidak biasa di internet, apa langkah paling tepat?',
                'explanation' => 'Jangan langsung menyimpulkan gambar asli atau AI. Periksa sumber, konteks, dan informasi pendukungnya.',
                'difficulty' => 'mudah',
                'options' => [
                    ['A', 'Langsung percaya karena terlihat nyata.', false],
                    ['B', 'Memeriksa sumber dan mencari informasi pembanding.', true],
                    ['C', 'Menganggap semua gambar hewan adalah AI.', false],
                    ['D', 'Membagikan gambar tanpa memeriksanya.', false],
                ],
            ],
            [
                'question_text' => 'Jika terdapat detail gambar hewan yang terlihat janggal, apa kesimpulan yang paling tepat?',
                'explanation' => 'Keanehan pada satu detail merupakan petunjuk untuk memeriksa lebih lanjut, bukan bukti pasti bahwa gambar dibuat oleh AI.',
                'difficulty' => 'mudah',
                'options' => [
                    ['A', 'Gambar pasti dibuat oleh AI.', false],
                    ['B', 'Gambar pasti asli.', false],
                    ['C', 'Gambar perlu diperiksa dengan petunjuk lainnya.', true],
                    ['D', 'Gambar tidak perlu diperhatikan.', false],
                ],
            ],
            [
                'question_text' => 'Mengapa kita tidak boleh menentukan keaslian gambar hanya berdasarkan satu ciri?',
                'explanation' => 'Satu ciri visual belum cukup untuk memastikan asal gambar. Perlu memeriksa beberapa petunjuk dan konteks gambar.',
                'difficulty' => 'mudah',
                'options' => [
                    ['A', 'Karena semua gambar memiliki kualitas yang sama.', false],
                    ['B', 'Karena satu ciri belum cukup untuk memastikan keaslian gambar.', true],
                    ['C', 'Karena gambar asli selalu terlihat sempurna.', false],
                    ['D', 'Karena gambar AI tidak bisa diperiksa.', false],
                ],
            ],
        ];

        foreach ($questions as $index => $data) {
            $question = Question::updateOrCreate(
                [
                    'chapter_id' => $chapter->id,
                    'sort_order' => $index + 1,
                ],
                [
                    'question_text' => $data['question_text'],
                    'explanation' => $data['explanation'],
                    'difficulty' => $data['difficulty'],
                    'is_active' => true,
                ]
            );

            foreach ($data['options'] as $optionIndex => $option) {
                $question->options()->updateOrCreate(
                    [
                        'option_key' => $option[0],
                    ],
                    [
                        'option_text' => $option[1],
                        'is_correct' => $option[2],
                        'sort_order' => $optionIndex + 1,
                    ]
                );
            }
        }
    }
}