<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('districts')->insert([
            [
                'name_ar' => 'الحي الإداري',
                'name_en' => 'Administrative District',
                'municipality_id' => 1, // لازم Municipality رقم 1 يكون موجود
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'حي الأعمال',
                'name_en' => 'Business District',
                'municipality_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'حي الجامعة',
                'name_en' => 'University District',
                'municipality_id' => 2, // مثال مرتبط ببلدية تانية
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
