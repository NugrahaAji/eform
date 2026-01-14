<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            OfficeSeeder::class,
            UserSeeder::class,
            CreditApplicationSeeder::class,
            ComplaintSeeder::class,
            ProvinceSeeder::class,
        ]);
    }
}
