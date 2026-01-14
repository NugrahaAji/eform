<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deposit;

class DepositSeeder extends Seeder
{
    public function run()
    {
        $deposits = [
            [
                'queueNumber' => 'SA1',
                'selectService' => 'Tabungan',
                'accountNumber' => '1234567890',
                'bankBranch' => 'Kantor Pusat Bandar Lampung',
                'accountOwner' => 'Ahmad Hidayat',
                'fullName' => 'Ahmad Hidayat',
                'phoneNumber' => '081298765432',
                'job' => 'Wiraswasta',
                'companyName' => 'CV. Sejahtera',
                'amount' => 5000000,
                'amountInWords' => 'Lima Juta Rupiah',
                'status' => 'Menunggu',
            ],
            [
                'queueNumber' => 'SA2',
                'selectService' => 'Deposito',
                'accountNumber' => '0987654321',
                'bankBranch' => 'Kantor Cabang Metro',
                'accountOwner' => 'Dewi Lestari',
                'fullName' => 'Dewi Lestari',
                'phoneNumber' => '085612345678',
                'job' => 'Pegawai Swasta',
                'companyName' => 'PT. Maju Terus',
                'amount' => 10000000,
                'amountInWords' => 'Sepuluh Juta Rupiah',
                'status' => 'Menunggu',
            ],
        ];

        foreach ($deposits as $deposit) {
            Deposit::create($deposit);
        }
    }
}
