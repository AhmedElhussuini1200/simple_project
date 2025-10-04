<?php

namespace Database\Seeders;

use App\Models\Payment_way;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class paymentWaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Payment_way::create([
            'name_ar' => 'المحفظة',
            'name_en' => 'wallet',
         ]); 
        Payment_way::create([
            'name_ar' => 'ميسر',
            'name_en' => 'moyasar',
         ]); 
    }
}
