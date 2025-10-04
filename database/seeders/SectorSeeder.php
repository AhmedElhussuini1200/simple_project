<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sectors')->insert([
            [
                'name_ar' => 'القطاع الأول',
                'name_en' => 'First Sector',
                'neighborhood_id' => 1, // لازم يكون عندك neighborhood برقم 1
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'القطاع الثاني',
                'name_en' => 'Second Sector',
                'neighborhood_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'القطاع الثالث',
                'name_en' => 'Third Sector',
                'neighborhood_id' => 2, // مثال على حي آخر
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
