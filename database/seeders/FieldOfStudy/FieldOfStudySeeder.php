<?php

namespace Database\Seeders\FieldOfStudy;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class FieldOfStudySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('fields_of_study')->insert([
            ['name' => 'ریاضی'],
            ['name' => 'فیزیک'],
            ['name' => 'مهندسی کامپیوتر'],
            ['name' => 'حقوق'],
        ]);
    }
}
