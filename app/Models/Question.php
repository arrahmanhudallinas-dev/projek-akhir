<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'chapter_id',
        'question_text',
        'explanation',
        'difficulty',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Pertanyaan dimiliki oleh satu chapter.
     */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    /**
     * Satu pertanyaan memiliki banyak pilihan jawaban.
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    /**
     * Satu pertanyaan dapat memiliki banyak media.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(QuestionAsset::class);
    }

    /**
     * Satu pertanyaan dapat muncul dalam banyak jawaban pemain.
     */
    public function quizAnswers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
