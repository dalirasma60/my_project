<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    // رزومه
    public function up(): void
    {
        Schema::create('personal_resumes', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');

            $table->foreignId('gender_id')
                ->constrained('genders')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('username')->unique();
            $table->string('father_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();

            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('resident_country')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_resumes');
    }
};
