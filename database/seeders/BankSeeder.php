<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name_ar' => 'بنك الازدهار السعودي', 'name_en' => 'Saudi Prosperity Bank'],
            ['name_ar' => 'بنك الريادة', 'name_en' => 'Al Riyada Bank'],
            ['name_ar' => 'البنك الوطني الحديث', 'name_en' => 'Modern National Bank'],
            ['name_ar' => 'بنك النخبة', 'name_en' => 'Elite Bank'],
            ['name_ar' => 'بنك الأمان', 'name_en' => 'Security Bank'],
        ];

        foreach ($data as $setting) {
            Bank::create($setting);
        }
    }
}
