<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Withdraw;

class WithdrawSeeder extends Seeder
{
    public function run()
    {
        $withdraws = [
            [
                'queueNumber' => 'TA1',
                'bankBranch' => 'Kantor Pusat Bandar Lampung',
                'ownerName' => 'Rudi Hartono',
                'accountNumber' => '5551234567',
                'accountType' => 'Tabungan',
                'currency' => 'IDR',
                'amount' => 3000000,
                'amountInWords' => 'Tiga Juta Rupiah',
                'status' => 'Menunggu',
            ],
            [
                'queueNumber' => 'TA2',
                'bankBranch' => 'Kantor Cabang Pringsewu',
                'ownerName' => 'Linda Sari',
                'accountNumber' => '5559876543',
                'accountType' => 'Giro',
                'currency' => 'IDR',
                'amount' => 7500000,
                'amountInWords' => 'Tujuh Juta Lima Ratus Ribu Rupiah',
                'status' => 'Menunggu',
            ],
        ];

        foreach ($withdraws as $withdraw) {
            Withdraw::create($withdraw);
        }
    }
}
