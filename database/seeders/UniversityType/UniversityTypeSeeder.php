<?php

namespace Database\Seeders\UniversityType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class UniversityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('university_types')->insert([
            ['name' => 'دولتی'],
            ['name' => 'غیرانتفاعی'],
            ['name' => 'پیام نور'],
            ['name' => 'آزاد'],
        ]);
    }
}
