<?php

namespace Database\Seeders\TeachingLevel;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class TeachingLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teaching_levels')->insert([
            ['name' => 'سطح 1'],
            ['name' => 'سطح 2'],
            ['name' => 'سطح 3'],
        ]);
    }
}
