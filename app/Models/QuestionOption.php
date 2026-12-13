<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionOption extends Model
{
    protected $fillable = [
        'question_id',
        'option_key',
        'option_text',
        'is_correct',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Pilihan jawaban dimiliki oleh satu pertanyaan.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Pilihan jawaban dapat dipilih dalam banyak jawaban pemain.
     */
    public function quizAnswers(): HasMany
    {
        return $this->hasMany(
            QuizAnswer::class,
            'selected_option_id'
        );
    }
    // Relasi ke media milik pilihan jawaban
    public function assets(): HasMany
    {
        return $this->hasMany(
            QuestionAsset::class,
            'question_option_id'
        );
    }
}
