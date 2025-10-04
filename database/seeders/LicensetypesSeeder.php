<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LicenseTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('license_type')->truncate();

        $now = Carbon::now();

        $licenseTypes = [
            ["name_ar" => "رخصة تشغيل", "name_en" => "Operating License", "created_at" => $now, "updated_at" => $now],
            ["name_ar" => "رخصة بناء", "name_en" => "Building License", "created_at" => $now, "updated_at" => $now],
            ["name_ar" => "رخصة قيادة", "name_en" => "Driving License", "created_at" => $now, "updated_at" => $now],
            ["name_ar" => "رخصة تجارية", "name_en" => "Commercial License", "created_at" => $now, "updated_at" => $now],
            ["name_ar" => "رخصة بيئية", "name_en" => "Environmental License", "created_at" => $now, "updated_at" => $now],
        ];

        DB::table('license_type')->insert($licenseTypes);
    }
}
