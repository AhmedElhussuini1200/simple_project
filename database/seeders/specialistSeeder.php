<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\Specialist;
use Illuminate\Database\Seeder;

class SpecialistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialists = [
            // Engineering
            ['name_en' => 'Civil Engineer',     'name_ar' => 'مهندس مدني',      'fields' => ['Engineering']],
            ['name_en' => 'Mechanical Engineer', 'name_ar' => 'مهندس ميكانيكا',  'fields' => ['Engineering']],
            
            // Medicine
            ['name_en' => 'Cardiologist',       'name_ar' => 'طبيب قلب',         'fields' => ['Medicine']],
            ['name_en' => 'Dentist',            'name_ar' => 'طبيب أسنان',       'fields' => ['Medicine']],

            // Business
            ['name_en' => 'Accountant',         'name_ar' => 'محاسب',            'fields' => ['Business']],
            ['name_en' => 'Marketing Expert',   'name_ar' => 'خبير تسويق',       'fields' => ['Business']],

            // Art
            ['name_en' => 'Graphic Designer',   'name_ar' => 'مصمم جرافيك',      'fields' => ['Art']],
            ['name_en' => 'Musician',           'name_ar' => 'عازف موسيقى',       'fields' => ['Art']],

            // Law
            ['name_en' => 'Lawyer',             'name_ar' => 'محامي',            'fields' => ['Law']],
            ['name_en' => 'Legal Consultant',   'name_ar' => 'مستشار قانوني',    'fields' => ['Law']],
        ];

        foreach ($specialists as $data) {
            $specialist = Specialist::create([
                'name_en' => $data['name_en'],
                'name_ar' => $data['name_ar'],
            ]);

            // Get Field IDs based on names
            $fieldIds = Field::whereIn('name_en', $data['fields'])->pluck('id')->toArray();
            $specialist->fields()->attach($fieldIds);
        }
    }
}
