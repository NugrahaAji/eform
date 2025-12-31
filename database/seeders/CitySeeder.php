<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        $cities = [
            ['name' => 'Bandar Lampung'],
            ['name' => 'Metro'],
            ['name' => 'Pringsewu'],
            ['name' => 'Jakarta Pusat'],
            ['name' => 'Jakarta Selatan'],
            ['name' => 'Bandung'],
            ['name' => 'Semarang'],
            ['name' => 'Surabaya'],
            ['name' => 'Medan'],
            ['name' => 'Palembang'],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}
