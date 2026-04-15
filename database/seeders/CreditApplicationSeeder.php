<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CreditApplication;
use Carbon\Carbon;
use Faker\Factory as Faker;

class CreditApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Clear existing data
        CreditApplication::truncate();

        // Generate 50 aplikasi kredit dengan berbagai status
        $this->command->info('Creating credit applications...');

        // 20 aplikasi dengan status SUBMITTED
        for ($i = 0; $i < 20; $i++) {
            $this->generateApplication($faker, CreditApplication::STATUS_SUBMITTED);
        }

        // 20 aplikasi dengan status SUCCESS
        for ($i = 0; $i < 20; $i++) {
            $this->generateApplication($faker, CreditApplication::STATUS_SUCCESS, true);
        }

        // 10 aplikasi dengan status REJECTED
        for ($i = 0; $i < 10; $i++) {
            $this->generateApplication($faker, CreditApplication::STATUS_REJECTED, true);
        }

        $this->command->info('Credit Application Seeder completed!');
        $this->command->info('Total applications created: 50');
        $this->command->info('- SUBMITTED: 20');
        $this->command->info('- SUCCESS: 20');
        $this->command->info('- REJECTED: 10');
    }

    private function generateApplication($faker, $status = 'SUBMITTED', $hasChecker = false)
    {
        // Generate random dates
        $createdAt = Carbon::now()->subDays(rand(1, 90));

        // Generate NIK unique
        $nik = $faker->unique()->numerify('################');

        // Random office codes from Model
        static $officeCodes = null;
        if ($officeCodes === null) {
            $officeCodes = \App\Models\Office::where('status', 'ACTIVE')->pluck('office_code')->toArray();
            if (empty($officeCodes)) {
                $officeCodes = ['BL001'];
            }
        }
        $officeCode = $faker->randomElement($officeCodes);

        // Generate resi number
        $resiNumber = $this->generateResiNumber($createdAt);

        // Data pemohon
        $personalData = [
            'name' => $faker->name,
            'NIK' => $nik,
            'NPWP' => $faker->optional(0.7)->numerify('###############'),
            'bornDate' => $faker->date('Y-m-d', '-25 years'),
            'bornPlace' => $faker->city,
            'gender' => $faker->randomElement(['Laki-laki', 'Perempuan']),
            'phone' => $faker->numerify('08##########'),
            'email' => $faker->unique()->safeEmail,
            'adress' => [
                'province' => 'Lampung',
                'city' => $faker->randomElement(['Bandar Lampung', 'Metro', 'Lampung Selatan', 'Lampung Tengah']),
                'district' => $faker->randomElement(['Kedaton', 'Tanjung Karang', 'Teluk Betung', 'Rajabasa']),
                'posCode' => $faker->numerify('#####'),
                'detail' => $faker->address,
            ],
            'file' => $faker->optional(0.6)->randomElement([
                'credit_applications/personal/1234567890_personal_ktp.pdf',
                'credit_applications/personal/1234567891_personal_npwp.jpg',
                null
            ]),
        ];

        // Data pekerjaan
        $jobData = [
            'name' => $faker->company,
            'unit' => $faker->randomElement(['Kantor Pusat', 'Cabang', 'Divisi Regional', 'Departemen']),
            'position' => $faker->jobTitle,
            'status' => $faker->randomElement(['Tetap', 'Kontrak', 'Probation']),
            'term' => $faker->numberBetween(1, 120), // dalam bulan
            'NPWP' => $faker->optional(0.8)->numerify('###############'),
            'adress' => [
                'province' => 'Lampung',
                'city' => $faker->randomElement(['Bandar Lampung', 'Metro', 'Lampung Selatan']),
                'district' => $faker->randomElement(['Kedaton', 'Tanjung Karang', 'Teluk Betung']),
                'posCode' => $faker->numerify('#####'),
                'detail' => $faker->address,
            ],
        ];

        // Data keluarga
        $familyData = [
            'father_name' => $faker->name('male'),
            'mother_name' => $faker->name('female'),
            'father_NIK' => $faker->numerify('################'),
            'mother_NIK' => $faker->numerify('################'),
            'emergency_contact' => [
                'name' => $faker->name,
                'status' => $faker->randomElement(['Suami', 'Istri', 'Ayah', 'Ibu', 'Saudara', 'Lainnya']),
                'phone' => $faker->numerify('08##########'),
            ],
            'adress' => [
                'province' => 'Lampung',
                'city' => $faker->city,
                'district' => $faker->randomElement(['Kedaton', 'Tanjung Karang', 'Teluk Betung']),
                'posCode' => $faker->numerify('#####'),
                'detail' => $faker->address,
            ],
            'file' => $faker->optional(0.5)->randomElement([
                'credit_applications/family/1234567890_family_kk.pdf',
                'credit_applications/family/1234567891_family_akta.jpg',
                null
            ]),
        ];

        // Data kredit
        $creditAmount = $faker->randomElement([
            5000000, 10000000, 15000000, 20000000, 25000000,
            30000000, 50000000, 75000000, 100000000, 150000000, 200000000
        ]);

        $income = $faker->numberBetween(5000000, 50000000);

        $creditData = [
            'amount' => $creditAmount,
            'term' => $faker->randomElement([12, 24, 36, 48, 60, 72, 84, 96, 120, 180, 240, 360]),
            'income' => $income,
            'additional_income' => $faker->optional(0.4)->numberBetween(0, 10000000) ?? 0,
            'office_code' => $officeCode,
            'purposes' => $faker->randomElement([
                'Renovasi Rumah',
                'Pembelian Kendaraan',
                'Modal Usaha',
                'Pendidikan Anak',
                'Biaya Kesehatan',
                'Pernikahan',
                'Pembelian Rumah',
                'Investasi Properti',
                'Pelunasan Hutang',
                'Kebutuhan Konsumtif'
            ]),
            'file' => $faker->optional(0.7)->randomElement([
                'credit_applications/credit/1234567890_credit_slip_gaji.pdf',
                'credit_applications/credit/1234567891_credit_proposal.pdf',
                null
            ]),
        ];

        // Checker data (jika sudah diproses)
        $checker = null;
        if ($hasChecker) {
            $checker = [
                'name' => $faker->name,
                'NPWP' => $faker->numerify('###############'),
                'checked_date' => Carbon::now()->subDays(rand(0, 30)),
            ];
        }

        // Response detail (jika ditolak)
        $responseDetail = null;
        if ($status === CreditApplication::STATUS_REJECTED) {
            $responseDetail = $faker->randomElement([
                'Dokumen tidak lengkap. Mohon melengkapi dokumen pendukung.',
                'Penghasilan tidak memenuhi syarat minimum untuk jumlah pinjaman yang diajukan.',
                'Riwayat kredit kurang baik berdasarkan hasil BI Checking.',
                'Jangka waktu pekerjaan kurang dari 1 tahun.',
                'Data yang diberikan tidak valid atau tidak sesuai dengan dokumen.',
                'Rasio hutang terhadap pendapatan melebihi batas maksimum.',
                'Usia pemohon tidak memenuhi kriteria pinjaman.',
                'Dokumen identitas sudah tidak berlaku atau kadaluarsa.',
                'Tidak ada jaminan yang cukup untuk jumlah pinjaman yang diajukan.',
                'Tujuan pinjaman tidak sesuai dengan kebijakan bank.'
            ]);
        }

        // Create application using Eloquent Model
        CreditApplication::create([
            'resi_number' => $resiNumber,
            'status' => $status,
            'response_detail' => $responseDetail,
            'office_code' => $officeCode,
            'maker' => [
                'personal_data' => $personalData,
                'job_data' => $jobData,
                'family_data' => $familyData,
                'credit_data' => $creditData,
            ],
            'checker' => $checker,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }

    private function generateResiNumber($date)
    {
        $dateStr = $date->format('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

        return "CA-{$dateStr}-{$random}";
    }
}
