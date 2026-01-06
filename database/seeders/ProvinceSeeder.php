<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use MongoDB\BSON\ObjectId;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Loading CSV files...');

        // Read CSV files
        $provincesData = $this->readCsv('provinsi.csv');
        $citiesData = $this->readCsv('kabupaten_kota.csv');
        $districtsData = $this->readCsv('kecamatan.csv');
        $villagesData = $this->readCsv('kelurahan.csv');

        // Clear existing data
        Province::truncate();

        $this->command->info('Processing data...');
        $bar = $this->command->getOutput()->createProgressBar(count($provincesData));

        foreach ($provincesData as $provinceRow) {
            $provinceId = trim($provinceRow['id']);
            $provinceName = trim($provinceRow['name']);

            // Get cities for this province
            $cities = [];
            foreach ($citiesData as $cityRow) {
                $cityId = trim($cityRow['id']);
                $cityName = trim($cityRow['name']);

                // Check if city belongs to this province (first 2 digits)
                if (substr($cityId, 0, 2) === $provinceId) {
                    // Get districts for this city
                    $districts = [];
                    foreach ($districtsData as $districtRow) {
                        $districtId = trim($districtRow['id']);
                        $districtName = trim($districtRow['name']);

                        // Check if district belongs to this city (first 4 digits)
                        if (substr($districtId, 0, 4) === substr($cityId, 0, 4)) {
                            // Get villages for this district
                            $villages = [];
                            foreach ($villagesData as $villageRow) {
                                $villageId = trim($villageRow['id']);
                                $villageName = trim($villageRow['name']);

                                // Check if village belongs to this district (first 7 digits)
                                if (substr($villageId, 0, 7) === $districtId) {
                                    $villages[] = [
                                        'id' => $villageId,
                                        'name' => $villageName
                                    ];
                                }
                            }

                            $districts[] = [
                                'id' => $districtId,
                                'name' => $districtName,
                                'villages' => $villages
                            ];
                        }
                    }

                    $cities[] = [
                        'id' => $cityId,
                        'name' => $cityName,
                        'districts' => $districts
                    ];
                }
            }

            // Insert province with nested data
            Province::create([
                'province_id' => $provinceId,
                'name' => $provinceName,
                'cities' => $cities
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();

        // Show statistics
        $totalProvinces = Province::count();
        $totalCities = 0;
        $totalDistricts = 0;
        $totalVillages = 0;

        $provinces = Province::all();
        foreach ($provinces as $province) {
            $cities = $province->cities ?? [];
            $totalCities += count($cities);

            foreach ($cities as $city) {
                $districts = $city['districts'] ?? [];
                $totalDistricts += count($districts);

                foreach ($districts as $district) {
                    $villages = $district['villages'] ?? [];
                    $totalVillages += count($villages);
                }
            }
        }

        $this->command->info("✅ Successfully imported!");
        $this->command->info("📊 Statistics:");
        $this->command->info("   - Provinces: {$totalProvinces}");
        $this->command->info("   - Cities: {$totalCities}");
        $this->command->info("   - Districts: {$totalDistricts}");
        $this->command->info("   - Villages: {$totalVillages}");
    }

    /**
     * Read CSV file and return array
     */
    private function readCsv($filename)
    {
        $filepath = database_path("seeders/data/{$filename}");

        if (!file_exists($filepath)) {
            $this->command->error("File not found: {$filepath}");
            return [];
        }

        $data = [];
        $handle = fopen($filepath, 'r');

        // Read header
        $header = fgetcsv($handle);

        // Read data rows
        while (($row = fgetcsv($handle)) !== false) {
            $data[] = array_combine($header, $row);
        }

        fclose($handle);

        return $data;
    }
}

/*
STRUKTUR FOLDER:
database/
  seeders/
    data/
      provinsi.csv
      kabupaten_kota.csv
      kecamatan.csv
      kelurahan.csv
    ProvinceSeeder.php

CARA MENJALANKAN:
1. Letakkan CSV files di folder database/seeders/data/
2. Run: php artisan db:seed --class=ProvinceSeeder

STRUKTUR DATA MONGODB:
{
  "_id": ObjectId("..."),
  "province_id": "11",
  "name": "Aceh",
  "cities": [
    {
      "id": "1101",
      "name": "Kabupaten Aceh Selatan",
      "districts": [
        {
          "id": "1101010",
          "name": "Bakongan",
          "villages": [
            {
              "id": "1101010001",
              "name": "Keude Bakongan"
            }
          ]
        }
      ]
    }
  ]
}
*/
