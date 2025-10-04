<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
    'name' => 'admin',
    'type' => 'admin',
    'email' => 'Admin@webstdy.com',
    'phone' => '0503245843',
    'password' => 'Admin@1234567',

    // الحقول الجديدة
    'start_contract_date' => now(),
    'end_contract_date' => now()->addYear(),
    'contract_file' => 'contracts/default.pdf',
    'signature_required' => false,
    'is_blocked' => false,

    // علاقات IDs (لازم يكونوا موجودين في جداولهم)
    'company_id' => 1,
    'contract_type_id' => 1,
    'contract_id' => 1,
    'reporting_to_id' => 1,
    'city_id' => 1,
    'municipality_id' => 1,
    'sectors_id' => 1,
    'neighborhood_id' => 1,
]);

        Admin::create([
            'name' => 'webstdy',
            'email' => 'support@webstdy.com',
            'password' => 'Support@1234567',
            'phone' => '0556963305',
        ]);


    }
}
