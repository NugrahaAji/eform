<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Office;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();

        $office = Office::first();

        if (!$office) {
            $this->command->error('No offices found. Please run OfficeSeeder first.');
            return;
        }

        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'SA001',
            'role' => User::ROLE_SUPER_ADMIN,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
        ]);

        // Create Helpdesk
        User::create([
            'name' => 'Helpdesk Demo',
            'username' => 'helpdesk',
            'email' => 'helpdesk@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'HD001',
            'role' => User::ROLE_HELPDESK,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
        ]);

        // Create CS
        User::create([
            'name' => 'Funding Officer Demo',
            'username' => 'fo',
            'email' => 'fo@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'FO001',
            'role' => User::ROLE_FO,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
        ]);

        $this->command->info('Successfully seeded 3 users.');
        $this->command->info('Default password for all users: password123');
    }
}
