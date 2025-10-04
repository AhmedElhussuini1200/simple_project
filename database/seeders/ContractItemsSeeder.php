<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Contract;

class ContractItemsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $contracts = Contract::all();

        foreach ($contracts as $contract) {
            $items = [
                [
                    'name_ar' => 'كمبيوتر محمول',
                    'name_en' => 'Laptop',
                    'item_description' => 'حاسوب محمول Core i7, 16GB RAM, 512GB SSD',
                    'quantity' => 5,
                    'unit_price' => 1500.00,
                    'unit_price_text' => '1500 USD لكل قطعة',
                    'total_price' => 5 * 1500.00,
                    'unit_id' => 1,
                    'contract_id' => $contract->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name_ar' => 'طابعة ليزر',
                    'name_en' => 'Laser Printer',
                    'item_description' => 'طابعة ليزر أحادية اللون بسرعة 30 ورقة/دقيقة',
                    'quantity' => 2,
                    'unit_price' => 250.00,
                    'unit_price_text' => '250 USD لكل قطعة',
                    'total_price' => 2 * 250.00,
                    'unit_id' => 1,
                    'contract_id' => $contract->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ];

            DB::table('contract_items')->insert($items);
        }
    }
}
