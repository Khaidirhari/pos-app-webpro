<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $userId = DB::table('users')->where('email', 'mkhaidirh2008@gmail.com')->value('id') ?? 1;
        $customerId = DB::table('customers')->value('id');
        $products = DB::table('products')->select('id','price')->limit(10)->get();

        if ($products->isEmpty()) {
            return;
        }

        $transactions = [];
        for ($i = 1; $i <= 8; $i++) {
            $subtotal = 0;
            // pick random product
            $p = $products->random();
            $qty = rand(1,3);
            $subtotal = $p->price * $qty;
            $tax = round($subtotal * 0.1, 2);
            $discount = 0;
            $total = $subtotal + $tax - $discount;

            $transactions[] = [
                'user_id' => $userId,
                'customer_id' => $customerId,
                'transaction_number' => 'TRX'.time().$i,
                'payment_method' => 'cash',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'amount_paid' => $total,
                'change' => 0,
                'status' => 'completed',
                'notes' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('transactions')->insert($transactions);
    }
}
