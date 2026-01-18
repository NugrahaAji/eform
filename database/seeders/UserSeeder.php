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
        // Clear existing data
        User::truncate();

        // Get first office for demo users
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

        // Create Kepala Cabang
        User::create([
            'name' => 'Kepala Cabang Demo',
            'username' => 'kepalacabang',
            'email' => 'kepalacabang@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'KC001',
            'role' => User::ROLE_KEPALA_CABANG,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
        ]);

        // Create Supervisor
        User::create([
            'name' => 'Supervisor Demo',
            'username' => 'supervisor',
            'email' => 'supervisor@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'SPV001',
            'role' => User::ROLE_SUPERVISOR,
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
            'name' => 'Customer Service Demo',
            'username' => 'cs',
            'email' => 'cs@banklampung.co.id',
            'password' => Hash::make('password123'),
            'npp' => 'CS001',
            'role' => User::ROLE_CS,
            'office_code' => $office->office_code,
            'office_name' => $office->name,
        ]);

        $this->command->info('Successfully seeded 5 users.');
        $this->command->info('Default password for all users: password123');
    }
}
