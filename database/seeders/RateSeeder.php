<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
        use App\Models\Rate;


class RateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        for ($i = 20; $i <= 50; $i++) {
                 Rate::create([
                        'mission_owner' => 6,
                        'profissionalist_id' => 6,
                        'mission_id' => 1,
                        'comment' => "تعليق رقم {$i}",
                        'rate' => rand(1, 5),
            ]);
        }

    }
}
