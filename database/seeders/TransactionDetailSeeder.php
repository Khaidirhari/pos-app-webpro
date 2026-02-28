<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionDetailSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $transactions = DB::table('transactions')->pluck('id');
        $products = DB::table('products')->select('id','price')->get();

        if ($transactions->isEmpty() || $products->isEmpty()) {
            return;
        }

        $details = [];
        foreach ($transactions as $trxId) {
            $p = $products->random();
            $qty = rand(1,3);
            $lineTotal = $p->price * $qty;
            $details[] = [
                'transaction_id' => $trxId,
                'product_id' => $p->id,
                'quantity' => $qty,
                'unit_price' => $p->price,
                'discount_per_item' => 0,
                'line_total' => $lineTotal,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('transaction_details')->insert($details);
    }
}
