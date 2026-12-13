<?php

namespace Database\Seeders;

use App\Models\MediaCategory;
use Illuminate\Database\Seeder;

class ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = [
            'gambar' => [
                'Hewan',
                'Manusia',
                'Alam',
                'Makanan dan Benda',
                'Bangunan dan Tempat',
            ],

            'video' => [
                'Hewan',
                'Manusia',
                'Alam',
                'Transportasi',
                'Aktivitas Sehari-hari',
            ],

            'suara' => [
                'Suara Hewan',
                'Suara Manusia',
                'Musik dan Instrumen',
                'Suara Alam',
                'Suara Buatan AI',
            ],
        ];

        foreach ($chapters as $categorySlug => $chapterNames) {
            $category = MediaCategory::where('slug', $categorySlug)
                ->firstOrFail();

            foreach ($chapterNames as $index => $chapterName) {
                $slug = \Illuminate\Support\Str::slug($chapterName);

                $category->chapters()->updateOrCreate(
                    [
                        'chapter_number' => $index + 1,
                    ],
                    [
                        'name' => $chapterName,
                        'slug' => $slug,
                        'description' => 'Pelajari cara mengenali '
                            . strtolower($chapterName)
                            . ' asli dan buatan AI.',
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}