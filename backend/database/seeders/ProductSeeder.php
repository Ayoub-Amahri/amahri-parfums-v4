<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = json_decode(
            file_get_contents(database_path('data/products.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        foreach ($products as $index => $product) {
            Product::upsert([
                [
                    'id' => $product['id'],
                    'sort_order' => $index + 1,
                    'category' => $product['category'],
                    'name' => $product['name'],
                    'brand' => $product['brand'] ?? null,
                    'image' => $product['image'],
                    'description' => $product['description'] ?? null,

                    'price_30' => $product['price30'],
                    'old_price_30' => $product['oldPrice30'] ?? null,
                    'price_50' => $product['price50'],

                    'badge' => $product['badge'] ?? null,
                    'gender' => $product['gender'] ?? null,
                    'top' => $product['top'] ?? null,
                    'heart' => $product['heart'] ?? null,
                    'base' => $product['base'] ?? null,

                    'illustrative_image' => $product['illustrativeImage'] ?? false,
                ]
            ], ['id']);
        }
    }
}