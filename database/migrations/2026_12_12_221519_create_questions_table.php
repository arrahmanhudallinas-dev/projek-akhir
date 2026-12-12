
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pilihan jawaban.
     */
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('option_key', 5);
            $table->text('option_text');

            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(
                ['question_id', 'option_key'],
                'question_options_question_key_unique'
            );
        });
    }

    /**
     * Menghapus tabel pilihan jawaban.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
