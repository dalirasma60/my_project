<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    //سوابق آموزشی
    public function up(): void
    {
        Schema::create('educational_records', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('duration_hours');

            $table->foreignId('executor_type_id')
                ->constrained('executor_types')
                ->cascadeOnDelete();

            $table->string('executor_name');

            $table->foreignId('county_id')
                ->constrained('counties')
                ->cascadeOnDelete();

            $table->foreignId('personal_resume_id')
                ->constrained('personal_resumes')
                ->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educational_records');
    }
};
