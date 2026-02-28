<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'mkhaidirh2008@gmail.com',
            'role' => 'admin',
            'email_verified_at' => now(),
            'password' => Hash::make('mkhaidirh2008@gmail.com'),
            'remember_token' => null,
        ]);

        // Create cashier user
        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@pos.com',
            'role' => 'cashier',
            'email_verified_at' => now(),
            'password' => Hash::make('cashier123'),
            'remember_token' => null,
        ]);

        // Create staff user
        User::create([
            'name' => 'Staff',
            'email' => 'staff@pos.com',
            'role' => 'staff',
            'email_verified_at' => now(),
            'password' => Hash::make('staff123'),
            'remember_token' => null,
        ]);

        // Additional random users
        User::factory(5)->create();
    }
}
