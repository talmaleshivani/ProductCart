<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $now = Carbon::now();

        // 11 Realistic Product Names
        $productNames = [
            'Mobile',
            'Laptop',
            'Headphones',
            'Smart Watch',
            'Tablet',
            'Bluetooth Speaker',
            'Keyboard',
            'Mouse',
            'Monitor',
            'Power Bank',
            'Camera',
        ];

        $products = [];

        foreach ($productNames as $index => $name) {
            $products[] = [
                'name' => $name,
                'price' => rand(5000, 60000), // Random realistic price
                'created_at' => $now,
                'updated_at' => $now,
                'created_by' => 1, // Assuming created by user_id 1
            ];
        }

        // Insert Products
        DB::table('products')->insert($products);

        // Insert Product Images (product_1_0.jpeg to product_11_0.jpeg)
        $images = [];

        foreach ($productNames as $index => $name) {
            $productId = $index + 1;

            $images[] = [
                'product_id' => $productId,
                'image' => 'product_' . $productId . '_0.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('product_images')->insert($images);
    }
}
