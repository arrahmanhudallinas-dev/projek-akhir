
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel chapters.
     */
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('media_category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->string('slug', 100);

            $table->unsignedTinyInteger('chapter_number');

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['media_category_id', 'chapter_number'],
                'chapters_category_number_unique'
            );

            $table->unique(
                ['media_category_id', 'slug'],
                'chapters_category_slug_unique'
            );
        });
    }

    /**
     * Menghapus tabel chapters.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
