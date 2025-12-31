<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run()
    {
        $districts = [
            ['name' => 'Teluk Betung Selatan'],
            ['name' => 'Tanjung Karang Pusat'],
            ['name' => 'Rajabasa'],
            ['name' => 'Sukarame'],
            ['name' => 'Kemiling'],
            ['name' => 'Metro Pusat'],
            ['name' => 'Metro Timur'],
            ['name' => 'Pringsewu'],
            ['name' => 'Pagelaran'],
        ];

        foreach ($districts as $district) {
            District::create($district);
        }
    }
}
