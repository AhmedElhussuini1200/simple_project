<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contract;

class contractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contracts = [
            [
                'name_ar' => 'عقد عمل',
                'name_en' => 'Employment Contract',
            ],
            [
                'name_ar' => 'عقد استشارة',
                'name_en' => 'Consulting Contract',
            ],
            [
                'name_ar' => 'عقد مقاولات',
                'name_en' => 'Construction Contract',
            ],
            [
                'name_ar' => 'عقد صيانة',
                'name_en' => 'Maintenance Contract',
            ],
            [
                'name_ar' => 'عقد إيجار',
                'name_en' => 'Rental Contract',
            ],
        ];

        foreach ($contracts as $contract) {
            Contract::create($contract);
        }
    }
}
