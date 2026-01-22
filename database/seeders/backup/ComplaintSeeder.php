<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Complaint;

class ComplaintSeeder extends Seeder
{
    public function run()
    {
        $complaints = [
            [
                'fullName' => 'Andi Wijaya',
                'phoneNumber' => '081387654321',
                'email' => 'andi.wijaya@email.com',
                'complaint' => 'Saya mengalami kendala saat melakukan transfer melalui mobile banking. Transaksi gagal tetapi saldo berkurang.',
                'status' => 'Menunggu',
            ],
            [
                'fullName' => 'Maya Putri',
                'phoneNumber' => '082456789012',
                'email' => 'maya.putri@email.com',
                'complaint' => 'Kartu ATM saya terblokir setelah 3 kali salah PIN. Mohon bantuan untuk membuka blokir.',
                'status' => 'Menunggu',
            ],
            [
                'fullName' => 'Hendra Gunawan',
                'phoneNumber' => '085678901234',
                'email' => 'hendra.g@email.com',
                'complaint' => 'Pelayanan di kantor cabang Metro sangat lambat. Sudah menunggu 2 jam untuk transaksi sederhana.',
                'status' => 'Menunggu',
            ],
        ];

        foreach ($complaints as $complaint) {
            Complaint::create($complaint);
        }
    }
}
