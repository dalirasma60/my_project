<?php

namespace Database\Seeders\TranslationType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class TranslationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('translation_types')->insert([
            ['name' => 'تألیف'],
            ['name' => 'ترجمه'],
        ]);

    }
}
