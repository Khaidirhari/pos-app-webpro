<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $categories = [
            ['name' => 'Elektronik', 'slug' => Str::slug('Elektronik'), 'description' => 'Perangkat elektronik umum', 'is_active' => true, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pakaian', 'slug' => Str::slug('Pakaian'), 'description' => 'Busana dan aksesoris', 'is_active' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Makanan & Minuman', 'slug' => Str::slug('Makanan & Minuman'), 'description' => 'Produk konsumsi', 'is_active' => true, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Perabotan Rumah', 'slug' => Str::slug('Perabotan Rumah'), 'description' => 'Perabot & dekorasi rumah', 'is_active' => true, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kosmetik & Kecantikan', 'slug' => Str::slug('Kosmetik & Kecantikan'), 'description' => 'Produk kecantikan', 'is_active' => true, 'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Olahraga & Hobi', 'slug' => Str::slug('Olahraga & Hobi'), 'description' => 'Peralatan olahraga dan hobi', 'is_active' => true, 'sort_order' => 6, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('categories')->insert($categories);
    }
}
