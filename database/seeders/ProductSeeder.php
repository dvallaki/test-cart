<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Support\Catalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Catalog::products() as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'name' => $product['name'],
                    'description' => "{$product['name']} is a {$product['category']} favorite loved for its quality and design.",
                    'price' => $product['price'],
                    'old_price' => $product['oldPrice'],
                    'category' => $product['category'],
                    'category_slug' => $product['categorySlug'],
                    'badge' => $product['badge'],
                    'rating' => $product['rating'],
                    'reviews_count' => $product['reviews'],
                    'image_tag' => $product['imageTag'],
                    'image_lock' => $product['imageLock'],
                ]
            );
        }
    }
}
