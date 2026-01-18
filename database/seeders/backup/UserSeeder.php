<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username' => 'adminsuper',
                'password' => Hash::make('admin123'),
                'role' => 'adminsuper',
                'officeCode' => '001',
            ],
            [
                'username' => 'cs_bandar',
                'password' => Hash::make('cs001123'),
                'role' => 'csbl',
                'officeCode' => '001',
            ],
            [
                'username' => 'helpdesk_bandar',
                'password' => Hash::make('help001123'),
                'role' => 'helpdeskbl',
                'officeCode' => '001',
            ],
            [
                'username' => 'teller_bandar',
                'password' => Hash::make('teller001123'),
                'role' => 'tellerbl',
                'officeCode' => '001',
            ],
            [
                'username' => 'cs_metro',
                'password' => Hash::make('cs002123'),
                'role' => 'csbl',
                'officeCode' => '002',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
