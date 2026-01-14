<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Office;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Loading CSV files...');

        // Read CSV files
        $officesData = $this->readCsv('office.csv');

        if (empty($officesData)) {
            $this->command->error('No data found in CSV file.');
            return;
        }

        // Clear existing data
        Office::truncate();

        $this->command->info('Processing data...');
        $bar = $this->command->getOutput()->createProgressBar(count($officesData));

        foreach ($officesData as $officeRow) {

            $officeCode = trim($officeRow['kodeKantor']);
            $officeName = trim($officeRow['namaKantor']);

            // Insert office with default active status
            Office::create([
                'office_code' => $officeCode,
                'name' => $officeName,
                'status' => Office::STATUS_ACTIVE,
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();

        // Show statistics
        $totalOffices = Office::count();
        $totalActive = Office::where('status', 'ACTIVE')->count();
        $totalFrozen = Office::where('status', 'FROZEN')->count();

        $this->command->info("✅ Successfully imported!");
        $this->command->info("📊 Statistics:");
        $this->command->info("   - Total Offices: {$totalOffices}");
        $this->command->info("   - Active Offices: {$totalActive}");
        $this->command->info("   - Frozen Offices: {$totalFrozen}");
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

        if ($header === false) {
            fclose($handle);
            $this->command->error("Failed to read CSV header.");
            return [];
        }

        // Clean header - remove quotes and trim whitespace
        $header = array_map(function($item) {
            return trim(str_replace(['"', "'"], '', $item));
        }, $header);

        // Debug: uncomment untuk melihat header
        // $this->command->info("Header: " . print_r($header, true));

        // Read data rows
        while (($row = fgetcsv($handle)) !== false) {
            // Clean row data - remove quotes and trim
            $row = array_map(function($item) {
                return trim(str_replace(['"', "'"], '', $item));
            }, $row);

            // Pastikan jumlah kolom sama dengan header
            if (count($row) === count($header)) {
                $data[] = array_combine($header, $row);
            }
        }

        fclose($handle);

        return $data;
    }
}
