<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Complaint;
use App\Models\Office;

class ComplaintSeeder extends Seeder
{
    public function run()
    {
        Complaint::truncate();

        // Get an active office for seeding
        $office = Office::where('status', 'ACTIVE')->first();
        $officeCode = $office ? $office->office_code : 'BL001';

        // Sample Complaint 1 - Pending
        Complaint::create([
            'status'        => Complaint::STATUS_PENDING,
            'resi_number'   => 'PO' . strtoupper(uniqid()),
            'office_code'   => $officeCode,
            // maker is a plain BSON object, not array of objects
            'maker'         => [
                'name'     => 'Rina Wijaya',
                'email'    => 'rina.wijaya@email.com',
                'phone'    => '081234567890',
                'rekening' => '1234567890',
            ],
            'subject'       => 'ATM tidak bisa digunakan',
            'detail'        => 'ATM saya sudah 2 hari tidak bisa digunakan untuk transaksi. Setiap kali mencoba muncul pesan error. Mohon bantuan segera.',
            'responder'     => null,
            'response_text' => null,
            'response_date' => null,
        ]);

        // Sample Complaint 2 - Responded
        Complaint::create([
            'status'        => Complaint::STATUS_RESPONDED,
            'resi_number'   => 'PO' . strtoupper(uniqid()),
            'office_code'   => $officeCode,
            'maker'         => [
                'name'     => 'Joko Prasetyo',
                'email'    => 'joko.prasetyo@email.com',
                'phone'    => '082345678901',
                'rekening' => '9876543210',
            ],
            'subject'       => 'Potongan biaya admin tidak sesuai',
            'detail'        => 'Bulan ini saya dikenakan biaya admin lebih besar dari biasanya tanpa ada pemberitahuan sebelumnya. Mohon penjelasan.',
            // responder is a plain BSON object, not array
            'responder'     => [
                'name' => 'Helpdesk Demo',
                'npp'  => 'HD001',
            ],
            'response_text' => 'Terima kasih atas laporannya. Kami telah melakukan pengecekan dan menemukan bahwa ada perubahan tarif biaya admin yang telah diinformasikan melalui website resmi kami bulan lalu. Namun kami akan memberikan kompensasi untuk bulan ini.',
            'response_date' => now(),
        ]);

        // Sample Complaint 3 - Pending
        Complaint::create([
            'status'        => Complaint::STATUS_PENDING,
            'resi_number'   => 'PO' . strtoupper(uniqid()),
            'office_code'   => $officeCode,
            'maker'         => [
                'name'     => 'Maria Magdalena',
                'email'    => 'maria.magdalena@email.com',
                'phone'    => '083456789012',
                'rekening' => '5555666677',
            ],
            'subject'       => 'Transaksi online banking gagal',
            'detail'        => 'Saya mencoba transfer melalui online banking tetapi transaksi selalu gagal. Padahal saldo mencukupi dan jaringan internet stabil.',
            'responder'     => null,
            'response_text' => null,
            'response_date' => null,
        ]);

        $this->command->info('Successfully seeded 3 complaints.');
    }
}
