<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teaching_records', function (Blueprint $table) {
            $table->foreignId('personal_resume_id')
                ->after('id')
                ->constrained('personal_resumes')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('teaching_records', function (Blueprint $table) {
            $table->dropForeign(['personal_resume_id']);
            $table->dropColumn('personal_resume_id');
        });
    }
};
