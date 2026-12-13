<?php

namespace Database\Seeders;

use App\Models\MediaCategory;
use Illuminate\Database\Seeder;

class MediaCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Gambar',
                'slug' => 'gambar',
                'description' => 'Belajar membedakan gambar asli dan gambar buatan AI.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Video',
                'slug' => 'video',
                'description' => 'Belajar mengenali video asli dan video buatan AI.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Suara',
                'slug' => 'suara',
                'description' => 'Belajar membedakan suara asli dan suara buatan AI.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            MediaCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}