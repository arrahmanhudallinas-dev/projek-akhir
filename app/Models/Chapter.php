<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    protected $fillable = [
        'media_category_id',
        'name',
        'slug',
        'chapter_number',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'chapter_number' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Chapter dimiliki oleh satu kategori.
     */
    public function mediaCategory(): BelongsTo
    {
        return $this->belongsTo(MediaCategory::class);
    }

    /**
     * Satu chapter memiliki banyak pertanyaan.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Satu chapter dapat memiliki banyak percobaan kuis.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}

