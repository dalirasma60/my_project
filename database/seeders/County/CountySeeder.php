<?php

namespace Database\Seeders\County;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CountySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('counties')->insert([
            // استان تهران
            ['name' => 'تهران'],
            ['name' => 'ری'],
            ['name' => 'شهریار'],
            ['name' => 'اسلامشهر'],
            ['name' => 'پاکدشت'],
            ['name' => 'ورامین'],

            // استان اصفهان
            ['name' => 'اصفهان'],
            ['name' => 'کاشان'],
            ['name' => 'نجف‌آباد'],
            ['name' => 'خمینی‌شهر'],

            // استان خراسان رضوی
            ['name' => 'مشهد'],
            ['name' => 'سبزوار'],
            ['name' => 'نیشابور'],
            ['name' => 'تربت حیدریه'],

            // استان فارس
            ['name' => 'شیراز'],
            ['name' => 'کازرون'],
            ['name' => 'مرودشت'],

            // استان مازندران
            ['name' => 'ساری'],
            ['name' => 'بابلسر'],
            ['name' => 'آمل'],

            // استان گیلان
            ['name' => 'رشت'],
            ['name' => 'آستارا'],
            ['name' => 'لنگرود'],

            // استان کرمان
            ['name' => 'کرمان'],
            ['name' => 'رفسنجان'],
            ['name' => 'سیرجان'],

            // استان خوزستان
            ['name' => 'اهواز'],
            ['name' => 'دزفول'],
            ['name' => 'آبادان'],

        ]);
    }
}
