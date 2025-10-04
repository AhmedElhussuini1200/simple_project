<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrioritySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('priorities')->insert([
            [
                'name_ar' => 'عاجلة جدًا',
                'name_en'    => 'critical',
                'color'   => '#b91c1c', // أحمر غامق
            ],
            [
                'name_ar' => 'عالية',
                'name_en'    => 'high',
                'color'   => '#f97316', // برتقالي
            ],
            [
                'name_ar' => 'متوسطة',
                'name_en'    => 'medium',
                'color'   => '#facc15', // أصفر
            ],
            [
                'name_ar' => 'منخفضة',
                'name_en'    => 'low',
                'color'   => '#22c55e', // أخضر
            ],
        ]);
    }
}
