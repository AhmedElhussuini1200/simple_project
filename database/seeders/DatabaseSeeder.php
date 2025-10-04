<?php

namespace Database\Seeders;

use App\Models\ContractType;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\BankSeeder;
use Database\Seeders\paymentWaySeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\CitySeeder;
use Database\Seeders\MunicipalitySeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\NeighborhoodSeeder;
use Database\Seeders\SectorSeeder;
use Database\Seeders\CompanySeeder;
use Database\Seeders\ContractsSeeder;
use Database\Seeders\ContractTypeSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    // public function run(): void
    // {
    //     // User::factory(10)->create();

    //     // User::factory()->create([
    //     //     'name' => 'Test User',
    //     //     'email' => 'test@example.com',
    //     // ]);
    //     $this->call([

    //         AdminSeeder::class,
    //         RoleSeeder::class,
    //         SettingSeeder::class,
    //         CitySeeder::class,

    //      ]);
    //  }
    public function run(): void
{
    $this->call([
        CitySeeder::class,
        MunicipalitySeeder::class,
        DistrictSeeder::class,
        NeighborhoodSeeder::class,
        SectorSeeder::class,
        CompanySeeder::class,
        ContractsSeeder::class,
        ContractTypeSeeder::class,
        AdminSeeder::class,
        RoleSeeder::class,
        SettingSeeder::class,
        unitSeeder::class,
        ContractItemsSeeder::class,
        // MissionSeeder::class,
        //   StatusSeeder::class,
        // PrioritySeeder::class,
    ]);
}

}
