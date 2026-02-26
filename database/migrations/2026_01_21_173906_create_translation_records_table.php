<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    //سوابق تایف و ترجمه
    public function up(): void
    {
        Schema::create('translation_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_resume_id')
                ->constrained('personal_resumes')
                ->cascadeOnDelete();

            $table->string('book_or_article_name');

            $table->foreignId('translation_type_id')
                ->constrained('translation_types')
                ->cascadeOnDelete();

            $table->year('publication_year');

            $table->string('publisher_name');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translation_records');
    }
};
