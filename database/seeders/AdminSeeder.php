<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'username' => 'admin',
            'password' => 'admin123', // Akan otomatis di-hash oleh setPasswordAttribute
            'role' => 'adminsuper',
            'officeCode' => '',
            'email' => 'admin@banklampung.co.id', // Tambahkan jika ada field email
        ]);
    }
}
