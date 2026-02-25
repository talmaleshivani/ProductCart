<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        // Create Cart for user_id = 1
        $cartId = DB::table('carts')->insertGetId([
            'user_id' => 1,
            'created_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Add only 2 items in cart
        DB::table('cart_items')->insert([
            [
                'cart_id' => $cartId,
                'product_id' => 1,
                'quantity' => 2,
                'price' => 25000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'cart_id' => $cartId,
                'product_id' => 2,
                'quantity' => 1,
                'price' => 15000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}