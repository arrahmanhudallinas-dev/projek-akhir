<?php

namespace App\Http\Controllers;

use App\Models\MediaCategory;
use Illuminate\View\View;


class PlayController extends Controller
{
    // Menampilkan semua kategori Play
    public function index(): View
    {
        $categories = MediaCategory::query()
            ->where('is_active', true)
            ->withCount([
                'chapters' => function ($query) {
                    $query->where('is_active', true);
                }
            ])
            ->orderBy('sort_order')
            ->get();

        return view('play.index', compact('categories'));
    }

    // Menampilkan chapter berdasarkan kategori
    public function chapters(MediaCategory $category): View
    {
        abort_unless($category->is_active, 404);

        $chapters = $category->chapters()
            ->where('is_active', true)
            ->withCount([
                'questions' => function ($query) {
                    $query->where('is_active', true);
                }
            ])
            ->orderBy('chapter_number')
            ->get();

        return view('play.chapters', compact(
            'category',
            'chapters'
        ));
    }
}