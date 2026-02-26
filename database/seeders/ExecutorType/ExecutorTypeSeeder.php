<?php

namespace Database\Seeders\ExecutorType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ExecutorTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('executor_types')->insert([
            ['name' => 'بهزیستی'],
            ['name' => 'آموزش و پرورش'],
            ['name' => 'سرای محله'],
            ['name' => 'دانشگاه'],
        ]);
    }
}
