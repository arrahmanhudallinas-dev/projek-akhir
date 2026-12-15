
<?php
namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoundHumanQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil chapter Suara Manusia pada kategori Suara.
        $chapter = Chapter::where('slug', 'suara-manusia')
            ->whereHas('mediaCategory', function ($query) {
                $query->where('slug', 'suara');
            })
            ->firstOrFail();

        // Lima audio untuk kuis Suara Manusia.
        $questions = [
            [
                'sort_order' => 1,
                'file' => 'dramaaa.mpeg',
                'correct_answer' => 'AI',
            ],
            [
                'sort_order' => 2,
                'file' => 'jkw.mpeg',
                'correct_answer' => 'ASLI',
            ],
            [
                'sort_order' => 3,
                'file' => 'prbowo.mpeg',
                'correct_answer' => 'ASLI',
            ],
            [
                'sort_order' => 4,
                'file' => 'indo.mpeg',
                'correct_answer' => 'ASLI',
            ],
            [
                'sort_order' => 5,
                'file' => 'raffi.mpeg',
                'correct_answer' => 'AI',
            ],
        ];

        $audioFolder = 'images/kuis/suara/manusia/';

        // Memastikan seluruh file audio tersedia.
        foreach ($questions as $item) {
            $path = $audioFolder . $item['file'];

            if (!is_file(public_path($path))) {
                throw new \RuntimeException(
                    "Audio tidak ditemukan: {$path}"
                );
            }

            if (!in_array($item['correct_answer'], ['AI', 'ASLI'], true)) {
                throw new \RuntimeException(
                    "Kunci jawaban soal {$item['sort_order']} tidak valid."
                );
            }
        }

        DB::transaction(function () use (
            $chapter,
            $questions,
            $audioFolder
        ) {
            // Mengaktifkan chapter Suara Manusia.
            $chapter->update([
                'is_active' => true,
            ]);

            foreach ($questions as $item) {
                // Membuat atau memperbarui pertanyaan.
                $question = $chapter->questions()->updateOrCreate(
                    [
                        'sort_order' => $item['sort_order'],
                    ],
                    [
                        'question_text' =>
                            'Dengarkan rekaman suara berikut dengan teliti. ' .
                            'Menurut kamu, apakah suara ini merupakan ' .
                            'suara manusia asli atau suara buatan AI?',

                        'explanation' =>
                            'Untuk mengenali suara AI, dengarkan ' .
                            'pelafalan, intonasi, jeda, ritme, dan karakter ' .
                            'suara. Namun, satu ciri saja tidak cukup untuk ' .
                            'memastikan asal rekaman. Periksa juga sumber ' .
                            'dan informasi pendukungnya.',

                        'difficulty' => 'mudah',
                        'is_active' => true,
                    ]
                );

                // Menghapus aset lama agar tidak terjadi duplikasi.
                $question->assets()->delete();

                // Memasukkan audio ke bagian pertanyaan.
                $question->assets()->create([
                    'asset_type' => 'audio',
                    'asset_url' => $audioFolder . $item['file'],
                    'mime_type' => 'audio/mpeg',
                    'alt_text' => 'Rekaman suara untuk kuis Suara Manusia',
                    'sort_order' => 1,
                ]);

                // Menghapus pilihan lama selain A dan B.
                $question->options()
                    ->whereNotIn('option_key', ['A', 'B'])
                    ->delete();

                // Pilihan A: suara manusia asli.
                $optionA = $question->options()->updateOrCreate(
                    [
                        'option_key' => 'A',
                    ],
                    [
                        'option_text' => 'Suara manusia asli',
                        'is_correct' => $item['correct_answer'] === 'ASLI',
                        'sort_order' => 1,
                    ]
                );

                // Pilihan B: suara buatan AI.
                $optionB = $question->options()->updateOrCreate(
                    [
                        'option_key' => 'B',
                    ],
                    [
                        'option_text' => 'Suara buatan AI',
                        'is_correct' => $item['correct_answer'] === 'AI',
                        'sort_order' => 2,
                    ]
                );

                // Pilihan jawaban hanya berupa teks.
                $optionA->assets()->delete();
                $optionB->assets()->delete();
            }

            // Menonaktifkan soal lama di luar lima soal ini.
            $chapter->questions()
                ->where('sort_order', '>', 5)
                ->update([
                    'is_active' => false,
                ]);
        });
    }
}
