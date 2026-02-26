<?php

namespace Database\Seeders\StudyGroup;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class StudyGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('study_groups')->insert([
            ['name' => 'علوم پایه'],
            ['name' => 'مهندسی'],
            ['name' => 'علوم انسانی'],
            ['name' => 'علوم پزشکی'],
        ]);
    }
}
