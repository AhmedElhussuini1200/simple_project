<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NeighborhoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('neighborhood')->insert([
            [
                'name_ar' => 'الحي الأول',
                'name_en' => 'First Neighborhood',
                'district_id' => 1, // لازم District برقم 1 يكون موجود
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'الحي الثاني',
                'name_en' => 'Second Neighborhood',
                'district_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_ar' => 'الحي الثالث',
                'name_en' => 'Third Neighborhood',
                'district_id' => 2, // مثال يخص District تاني
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
