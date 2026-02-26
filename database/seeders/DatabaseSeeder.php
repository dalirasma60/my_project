<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\Gender\GenderSeeder;
use Database\Seeders\EducationLevel\EducationLevelSeeder;
use Database\Seeders\StudyGroup\StudyGroupSeeder;
use Database\Seeders\FieldOfStudy\FieldOfStudySeeder;
use Database\Seeders\UniversityType\UniversityTypeSeeder;
use Database\Seeders\ExecutorType\ExecutorTypeSeeder;
use Database\Seeders\County\CountySeeder;
use Database\Seeders\TranslationType\TranslationTypeSeeder;
use Database\Seeders\TeachingLevel\TeachingLevelSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(GenderSeeder::class);
        $this->call(EducationLevelSeeder::class);
        $this->call(StudyGroupSeeder::class);
        $this->call(FieldOfStudySeeder::class);
        $this->call(UniversityTypeSeeder::class);
        $this->call(ExecutorTypeSeeder::class);
        $this->call(CountySeeder::class);
        $this->call(TranslationTypeSeeder::class);
        $this->call(TeachingLevelSeeder::class);

    }
}
