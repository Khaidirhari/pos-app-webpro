<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $getId = function ($slug) {
            return DB::table('categories')->where('slug', $slug)->value('id');
        };

        $products = [
            // Elektronik
            ['category_id' => $getId('elektronik'), 'name' => 'Smartphone XYZ', 'sku' => 'SM-XYZ-001', 'slug' => Str::slug('Smartphone XYZ'), 'description' => 'Smartphone modern', 'price' => 2500000, 'cost' => 1800000, 'stock' => 50, 'reorder_level' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $getId('elektronik'), 'name' => 'Laptop ABC', 'sku' => 'LP-ABC-001', 'slug' => Str::slug('Laptop ABC'), 'description' => 'Laptop serbaguna', 'price' => 8500000, 'cost' => 6000000, 'stock' => 20, 'reorder_level' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            // Pakaian
            ['category_id' => $getId('pakaian'), 'name' => 'Kaos Polos', 'sku' => 'PK-TS-001', 'slug' => Str::slug('Kaos Polos'), 'description' => 'Kaos nyaman', 'price' => 80000, 'cost' => 30000, 'stock' => 200, 'reorder_level' => 20, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $getId('pakaian'), 'name' => 'Jeans Regular', 'sku' => 'PK-JN-001', 'slug' => Str::slug('Jeans Regular'), 'description' => 'Jeans awet', 'price' => 150000, 'cost' => 70000, 'stock' => 100, 'reorder_level' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            // Makanan & Minuman
            ['category_id' => $getId('makanan-minuman'), 'name' => 'Kopi Arabica', 'sku' => 'FM-KP-001', 'slug' => Str::slug('Kopi Arabica'), 'description' => 'Kopi premium', 'price' => 120000, 'cost' => 60000, 'stock' => 150, 'reorder_level' => 15, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => $getId('makanan-minuman'), 'name' => 'Teh Hijau', 'sku' => 'FM-TH-001', 'slug' => Str::slug('Teh Hijau'), 'description' => 'Teh berkualitas', 'price' => 45000, 'cost' => 15000, 'stock' => 120, 'reorder_level' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            // Perabotan Rumah
            ['category_id' => $getId('perabotan-rumah'), 'name' => 'Lampu Meja', 'sku' => 'HM-LP-001', 'slug' => Str::slug('Lampu Meja'), 'description' => 'Lampu dekoratif', 'price' => 200000, 'cost' => 90000, 'stock' => 60, 'reorder_level' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            // Kosmetik & Kecantikan
            ['category_id' => $getId('kosmetik-kecantikan'), 'name' => 'Lipstik Merah', 'sku' => 'BE-LP-001', 'slug' => Str::slug('Lipstik Merah'), 'description' => 'Lipstik tahan lama', 'price' => 65000, 'cost' => 20000, 'stock' => 80, 'reorder_level' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            // Olahraga & Hobi
            ['category_id' => $getId('olahraga-hobi'), 'name' => 'Yoga Mat', 'sku' => 'SP-YM-001', 'slug' => Str::slug('Yoga Mat'), 'description' => 'Mat yoga anti slip', 'price' => 200000, 'cost' => 80000, 'stock' => 40, 'reorder_level' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];

        // Filter out any items where category_id is null (in case slug lookup failed)
        $products = array_filter($products, fn($p) => !is_null($p['category_id']));

        if (!empty($products)) {
            DB::table('products')->insert(array_values($products));
        }
    }
}
