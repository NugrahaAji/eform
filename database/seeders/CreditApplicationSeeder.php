<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CreditApplication;
use App\Models\Office;

class CreditApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data
        CreditApplication::truncate();

        $office = Office::first();

        if (!$office) {
            $this->command->error('No offices found. Please run OfficeSeeder first.');
            return;
        }

        // Sample Credit Application 1 - SUBMIT
        CreditApplication::create([
            'type' => CreditApplication::TYPE_PERORANGAN,
            'status' => CreditApplication::STATUS_SUBMIT,
            'response_detail' => null,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
            'maker' => [
                [
                    'name' => 'Budi Santoso',
                    'NIK' => '1234567890123456',
                    'NPWP' => '123456789012345',
                    'bornDate' => '1990-05-15',
                    'bornPlace' => 'Bandar Lampung',
                    'gender' => 'Laki-laki',
                    'phone' => '081234567890',
                    'email' => 'budi.santoso@email.com',
                    'address' => [
                        [
                            'province' => 'Lampung',
                            'city' => 'Bandar Lampung',
                            'district' => 'Telukbetung',
                            'posCode' => '35000',
                            'detail' => 'Jl. Raya No. 123'
                        ]
                    ],
                    'company' => [
                        [
                            'name' => 'PT. Maju Jaya',
                            'address' => [
                                [
                                    'province' => 'Lampung',
                                    'city' => 'Bandar Lampung',
                                    'district' => 'Tanjung Karang',
                                    'posCode' => '35000',
                                    'detail' => 'Jl. Industri No. 45'
                                ]
                            ],
                            'status' => 'Karyawan Tetap',
                            'companyField' => 'Perdagangan',
                            'monthlyIncome' => 8000000
                        ]
                    ],
                    'term' => 24,
                    'collateral' => 'Sertifikat Rumah',
                    'applicationDetail' => 'Pengajuan kredit untuk renovasi rumah'
                ]
            ],
            'checker' => [],
            'reviewer' => [],
            'validator' => []
        ]);

        // Sample Credit Application 2 - CHECKED
        CreditApplication::create([
            'type' => CreditApplication::TYPE_PERORANGAN,
            'status' => CreditApplication::STATUS_CHECKED,
            'response_detail' => null,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
            'maker' => [
                [
                    'name' => 'Siti Aminah',
                    'NIK' => '9876543210987654',
                    'NPWP' => '987654321098765',
                    'bornDate' => '1985-08-20',
                    'bornPlace' => 'Metro',
                    'gender' => 'Perempuan',
                    'phone' => '082345678901',
                    'email' => 'siti.aminah@email.com',
                    'address' => [
                        [
                            'province' => 'Lampung',
                            'city' => 'Metro',
                            'district' => 'Metro Pusat',
                            'posCode' => '34111',
                            'detail' => 'Jl. Ahmad Yani No. 67'
                        ]
                    ],
                    'company' => [
                        [
                            'name' => 'CV. Berkah Selalu',
                            'address' => [
                                [
                                    'province' => 'Lampung',
                                    'city' => 'Metro',
                                    'district' => 'Metro Pusat',
                                    'posCode' => '34111',
                                    'detail' => 'Jl. Gatot Subroto No. 12'
                                ]
                            ],
                            'status' => 'Pegawai Swasta',
                            'companyField' => 'Jasa',
                            'monthlyIncome' => 6000000
                        ]
                    ],
                    'term' => 12,
                    'collateral' => 'BPKB Motor',
                    'applicationDetail' => 'Pengajuan kredit modal usaha'
                ]
            ],
            'checker' => [
                [
                    'name' => 'Customer Service Demo',
                    'NPP' => 'CS001'
                ]
            ],
            'reviewer' => [],
            'validator' => []
        ]);

        // Sample Credit Application 3 - APPROVED
        CreditApplication::create([
            'type' => CreditApplication::TYPE_PERORANGAN,
            'status' => CreditApplication::STATUS_APPROVED,
            'response_detail' => null,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
            'maker' => [
                [
                    'name' => 'Ahmad Hidayat',
                    'NIK' => '5555666677778888',
                    'NPWP' => '555566667777888',
                    'bornDate' => '1988-03-10',
                    'bornPlace' => 'Lampung Tengah',
                    'gender' => 'Laki-laki',
                    'phone' => '083456789012',
                    'email' => 'ahmad.hidayat@email.com',
                    'address' => [
                        [
                            'province' => 'Lampung',
                            'city' => 'Lampung Tengah',
                            'district' => 'Gunung Sugih',
                            'posCode' => '34161',
                            'detail' => 'Jl. Soekarno Hatta No. 89'
                        ]
                    ],
                    'company' => [
                        [
                            'name' => 'PT. Sukses Abadi',
                            'address' => [
                                [
                                    'province' => 'Lampung',
                                    'city' => 'Lampung Tengah',
                                    'district' => 'Gunung Sugih',
                                    'posCode' => '34161',
                                    'detail' => 'Kawasan Industri Blok A'
                                ]
                            ],
                            'status' => 'Karyawan Tetap',
                            'companyField' => 'Manufaktur',
                            'monthlyIncome' => 10000000
                        ]
                    ],
                    'term' => 36,
                    'collateral' => 'Sertifikat Tanah',
                    'applicationDetail' => 'Pengajuan kredit pembelian kendaraan'
                ]
            ],
            'checker' => [
                [
                    'name' => 'Customer Service Demo',
                    'NPP' => 'CS001'
                ]
            ],
            'reviewer' => [
                [
                    'name' => 'Supervisor Demo',
                    'NPP' => 'SPV001'
                ]
            ],
            'validator' => [
                [
                    'name' => 'Kepala Cabang Demo',
                    'NPP' => 'KC001'
                ]
            ]
        ]);

        $this->command->info('Successfully seeded 3 credit applications.');
    }
}
