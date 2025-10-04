<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Municipality;
use App\Models\City;

class MunicipalitySeeder extends Seeder
{
    public function run(): void
    {
        $municipalities = [
            'الرياض' => ['بلدية الشمال', 'بلدية الجنوب', 'بلدية الشرق', 'بلدية الغرب'],
            'جدة' => ['بلدية المطار', 'بلدية البلد', 'بلدية الجامعة'],
            'مكة المكرمة' => ['بلدية العزيزية', 'بلدية الشوقية'],
            'المدينة المنورة' => ['بلدية العوالي', 'بلدية قباء'],
        ];

        foreach ($municipalities as $cityName => $munis) {
            $city = City::where('name_ar', $cityName)->first();

            if ($city) {
                foreach ($munis as $muni) {
                    Municipality::create([
                        'name_ar' => $muni,
                        'name_en' => $muni, // ممكن تترجم للإنجليزي لو تحب
                        'city_id' => $city->id,
                    ]);
                }
            }
        }
    }
}
