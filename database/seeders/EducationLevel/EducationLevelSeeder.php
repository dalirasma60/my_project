<?php

namespace Database\Seeders\EducationLevel;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class EducationLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('education_levels')->insert([
            ['name' => 'دیپلم'],
            ['name' => 'کارشناسی'],
            ['name' => 'کارشناسی ارشد'],
            ['name' => 'دکترا'],
        ]);
    }
}
