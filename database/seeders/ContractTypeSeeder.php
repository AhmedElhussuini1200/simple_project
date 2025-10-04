<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContractType;

class ContractTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contractTypes = [
            [
                'name_ar' => 'دوام كامل',
                'name_en' => 'Full-time',
            ],
            [
                'name_ar' => 'دوام جزئي',
                'name_en' => 'Part-time',
            ],
            [
                'name_ar' => 'مؤقت',
                'name_en' => 'Temporary',
            ],
            [
                'name_ar' => 'حر',
                'name_en' => 'Freelance',
            ],
            [
                'name_ar' => 'تدريب',
                'name_en' => 'Internship',
            ],
        ];

        foreach ($contractTypes as $type) {
            ContractType::create($type);
        }
    }
}
