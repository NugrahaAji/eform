<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OperationalOffice;

class OperationalOfficeSeeder extends Seeder
{
    public function run()
    {
        $offices = [
            ['office_name' => 'Kantor Pusat Bandar Lampung'],
            ['office_name' => 'Kantor Cabang Metro'],
            ['office_name' => 'Kantor Cabang Pringsewu'],
            ['office_name' => 'Kantor Cabang Kotabumi'],
            ['office_name' => 'Kantor Kas Rajabasa'],
        ];

        foreach ($offices as $office) {
            OperationalOffice::create($office);
        }
    }
}
