<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    public function run()
    {
        $provinces = [
            ['name' => 'Lampung'],
            ['name' => 'DKI Jakarta'],
            ['name' => 'Jawa Barat'],
            ['name' => 'Jawa Tengah'],
            ['name' => 'Jawa Timur'],
            ['name' => 'Sumatera Utara'],
            ['name' => 'Sumatera Selatan'],
            ['name' => 'Bali'],
        ];

        foreach ($provinces as $province) {
            Province::create($province);
        }
    }
}
