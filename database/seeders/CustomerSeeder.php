<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $customers = [
            ['name' => 'PT Maju Jaya', 'email' => 'contact@majujaya.co.id', 'phone' => '08111111111', 'address' => 'Jl. Industri No.1', 'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'postal_code' => '10110', 'credit_limit' => 30000000, 'outstanding_balance' => 0, 'customer_type' => 'wholesale', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Toko Elektronik Pusat', 'email' => 'sales@tokel.com', 'phone' => '08222222222', 'address' => 'Jl. Elektronik 5', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40111', 'credit_limit' => 15000000, 'outstanding_balance' => 0, 'customer_type' => 'wholesale', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'phone' => '08333333333', 'address' => 'Jl. Melati 3', 'city' => 'Surabaya', 'province' => 'Jawa Timur', 'postal_code' => '60211', 'credit_limit' => 5000000, 'outstanding_balance' => 0, 'customer_type' => 'retail', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('customers')->insert($customers);
    }
}
