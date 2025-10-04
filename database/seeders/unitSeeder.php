<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class unitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('unites')->truncate();
         $now = Carbon::now();





         $unites = [
            ["name_en" => "Piece", "name_ar" => "قطعة", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Box", "name_ar" => "علبة", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Pack", "name_ar" => "عبوة", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Bottle", "name_ar" => "زجاجة", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Kilogram", "name_ar" => "كيلوجرام", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Gram", "name_ar" => "جرام", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Liter", "name_ar" => "لتر", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Milliliter", "name_ar" => "مليلتر", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Meter", "name_ar" => "متر", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Centimeter", "name_ar" => "سنتيمتر", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Hour", "name_ar" => "ساعة", "created_at" => $now, "updated_at" => $now],
            ["name_en" => "Minute", "name_ar" => "دقيقة", "created_at" => $now, "updated_at" => $now],
        ];
                DB::table('unites')->insert($unites);

    }
}
