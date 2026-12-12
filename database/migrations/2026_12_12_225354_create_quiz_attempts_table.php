
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel riwayat percobaan kuis.
     */
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('chapter_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('status', 20)->default('in_progress');

            $table->unsignedSmallInteger('total_questions')->default(0);
            $table->unsignedSmallInteger('correct_answers')->default(0);
            $table->unsignedSmallInteger('wrong_answers')->default(0);

            $table->decimal('score', 5, 2)->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'chapter_id']);
        });
    }

    /**
     * Menghapus tabel riwayat percobaan kuis.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
