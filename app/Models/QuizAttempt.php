<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'chapter_id',
        'status',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'score',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_questions' => 'integer',
            'correct_answers' => 'integer',
            'wrong_answers' => 'integer',
            'score' => 'decimal:2',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Relasi ke pemain
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke chapter
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    // Relasi ke jawaban pemain
    public function quizAnswers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }
}