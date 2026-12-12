
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel media pendukung pertanyaan.
     */
    public function up(): void
    {
        Schema::create('question_assets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('question_option_id')
                ->nullable()
                ->constrained('question_options')
                ->cascadeOnDelete();

            $table->string('asset_type', 20);
            $table->text('asset_url');

            $table->string('mime_type', 100)->nullable();
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel media pendukung pertanyaan.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_assets');
    }
};
