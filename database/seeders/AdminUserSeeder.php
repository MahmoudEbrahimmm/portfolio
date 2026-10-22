<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update dedicated admin account
        User::updateOrCreate(
            ['email' => 'admin@portfolio.com'],
            [
                'name' => 'Mahmoud Ebrahim (Admin)',
                'password' => Hash::make('admin123456'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Also ensure mahmoud@gmail.com has admin role and a verified password if needed
        User::updateOrCreate(
            ['email' => 'mahmoud@gmail.com'],
            [
                'name' => 'Mahmoud Ebrahim',
                'password' => Hash::make('admin123456'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin accounts configured successfully with password: admin123456');
    }
}
