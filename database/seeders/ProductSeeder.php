<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $products = [
            [
                'sku'         => 'SKU001',
                'name'        => 'Produk A',
                'category_id' => 1, // pastikan category_id ini ada di tabel categories
                'price'       => 15.50,
                'stock'       => 10,
            ],
            [
                'sku'         => 'SKU002',
                'name'        => 'Produk B',
                'category_id' => 1,
                'price'       => 20.00,
                'stock'       => 5,
            ],
            [
                'sku'         => 'SKU003',
                'name'        => 'Produk C',
                'category_id' => 2,
                'price'       => 7.25,
                'stock'       => 25,
            ],
            [
                'sku'         => 'SKU004',
                'name'        => 'Produk D',
                'category_id' => 2,
                'price'       => 12.75,
                'stock'       => 8,
            ],
        ];

        foreach ($products as $product) {
        Product::updateOrCreate(
        ['sku' => $product['sku']],
        [
            'name'        => $product['name'],
            'category_id' => $product['category_id'],
            'price'       => $product['price'],
            'stock'       => $product['stock'],
        ]
    );
}

    }
}
