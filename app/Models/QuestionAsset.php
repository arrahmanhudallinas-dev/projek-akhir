<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAsset extends Model
{
    protected $fillable = [
        'question_id',
        'question_option_id',
        'asset_type',
        'asset_url',
        'mime_type',
        'alt_text',
        'caption',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // Relasi ke soal
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // Relasi ke pilihan jawaban (jika media terkait pilihan tertentu)
    public function questionOption(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class);
    }
}