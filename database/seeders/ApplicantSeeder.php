<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Applicant;

class ApplicantSeeder extends Seeder
{
    public function run()
    {
        $applicants = [
            [
                'resiNumber' => 'BL' . strtoupper(uniqid()),
                'nik' => '1871012501900001',
                'fullName' => 'Budi Santoso',
                'placeOfBirth' => 'Bandar Lampung',
                'dateOfBirth' => '1990-01-25',
                'gender' => 'Laki-laki',
                'phoneNumber' => '081234567890',
                'email' => 'budi.santoso@email.com',
                'residentialAddress' => 'Jl. Raden Intan No. 45',
                'residentialProvince' => 'Lampung',
                'residentialCity' => 'Bandar Lampung',
                'residentialDistrict' => 'Teluk Betung Selatan',
                'posCode' => '35221',
                'companyName' => 'CV. Maju Jaya',
                'businessAddress' => 'Jl. Z.A. Pagar Alam No. 12',
                'businessProvince' => 'Lampung',
                'businessCity' => 'Bandar Lampung',
                'businessDistrict' => 'Rajabasa',
                'businessPosCode' => '35142',
                'businessPlaceStatus' => 'Milik Sendiri',
                'businessSector' => 'Perdagangan',
                'loanTerm' => 24,
                'loanUsageDescription' => 'Modal usaha untuk pengembangan toko',
                'loanCollateral' => 'Sertifikat Tanah',
                'status' => 'Menunggu',
            ],
            [
                'resiNumber' => 'BL' . strtoupper(uniqid()),
                'nik' => '1871015006850002',
                'fullName' => 'Siti Aminah',
                'placeOfBirth' => 'Metro',
                'dateOfBirth' => '1985-06-10',
                'gender' => 'Perempuan',
                'phoneNumber' => '082345678901',
                'email' => 'siti.aminah@email.com',
                'residentialAddress' => 'Jl. Ahmad Yani No. 78',
                'residentialProvince' => 'Lampung',
                'residentialCity' => 'Metro',
                'residentialDistrict' => 'Metro Pusat',
                'posCode' => '34111',
                'companyName' => 'Toko Berkah',
                'businessAddress' => 'Jl. Sudirman No. 34',
                'businessProvince' => 'Lampung',
                'businessCity' => 'Metro',
                'businessDistrict' => 'Metro Timur',
                'businessPosCode' => '34112',
                'businessPlaceStatus' => 'Sewa',
                'businessSector' => 'Retail',
                'loanTerm' => 36,
                'loanUsageDescription' => 'Renovasi dan tambah stok barang',
                'loanCollateral' => 'BPKB Mobil',
                'status' => 'Menunggu',
            ],
        ];

        foreach ($applicants as $applicant) {
            Applicant::create($applicant);
        }
    }
}
