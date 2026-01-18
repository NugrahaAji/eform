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
        // $villagesData = $this->readCsv('kelurahan.csv');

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

                        $districts[] = [
                            'id' => $districtId,
                            'name' => $districtName
                        ];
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

        $provinces = Province::all();
        foreach ($provinces as $province) {
            $cities = $province->cities ?? [];
            $totalCities += count($cities);

            foreach ($cities as $city) {
                $districts = $city['districts'] ?? [];
                $totalDistricts += count($districts);
            }
        }

        $this->command->info("✅ Successfully imported!");
        $this->command->info("📊 Statistics:");
        $this->command->info("   - Provinces: {$totalProvinces}");
        $this->command->info("   - Cities: {$totalCities}");
        $this->command->info("   - Districts: {$totalDistricts}");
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
