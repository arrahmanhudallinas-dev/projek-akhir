
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel jawaban pemain.
     */
    public function up(): void
    {
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_attempt_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('selected_option_id')
                ->nullable()
                ->constrained('question_options')
                ->nullOnDelete();

            $table->text('selected_option_text')->nullable();

            $table->boolean('is_correct')->default(false);

            $table->timestamp('answered_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['quiz_attempt_id', 'question_id'],
                'quiz_answers_attempt_question_unique'
            );
        });
    }

    /**
     * Menghapus tabel jawaban pemain.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};
