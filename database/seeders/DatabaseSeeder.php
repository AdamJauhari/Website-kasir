<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $products = [
            [
                'name' => 'Indomie Goreng',
                'sku' => 'MIE-001',
                'category' => 'Makanan',
                'purchase_price' => 2500,
                'selling_price' => 3000,
                'stock' => 50,
                'low_stock_threshold' => 10,
            ],
            [
                'name' => 'Kopi Kapal Api',
                'sku' => 'KOP-001',
                'category' => 'Minuman',
                'purchase_price' => 1000,
                'selling_price' => 1500,
                'stock' => 100,
                'low_stock_threshold' => 20,
            ],
            [
                'name' => 'Beras Pandan Wangi 5kg',
                'sku' => 'BKM-001',
                'category' => 'Sembako',
                'purchase_price' => 65000,
                'selling_price' => 70000,
                'stock' => 15,
                'low_stock_threshold' => 5,
            ],
            [
                'name' => 'Teh Pucuk Harum',
                'sku' => 'MIN-002',
                'category' => 'Minuman',
                'purchase_price' => 3000,
                'selling_price' => 4000,
                'stock' => 24,
                'low_stock_threshold' => 10,
            ],
            [
                'name' => 'Minyak Goreng Bimoli 1L',
                'sku' => 'SMK-002',
                'category' => 'Sembako',
                'purchase_price' => 18000,
                'selling_price' => 21000,
                'stock' => 3, // Sengaja diset rendah untuk test indikator stok menipis
                'low_stock_threshold' => 5,
            ]
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
