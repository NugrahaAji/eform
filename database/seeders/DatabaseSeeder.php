<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            ProvinceSeeder::class,
            CitySeeder::class,
            DistrictSeeder::class,
            OperationalOfficeSeeder::class,
            ApplicantSeeder::class,
            DepositSeeder::class,
            WithdrawSeeder::class,
            ComplaintSeeder::class,
        ]);
    }
}
