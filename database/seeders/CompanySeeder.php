<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         Company::create([
            'name_ar'   => 'شركة الويب',
            'name_en'   => 'Web Company',
            'address'   => 'Riyadh, Saudi Arabia',
            'tax_number'=> '1234567890',
            'email'     => 'company@webstdy.com',
            'city_id'   => 1, // لازم يكون فيه مدينة برقم ID=1 في جدول cities
            'stamp'     => 'stamps/default.png',
        ]);
    }
}
