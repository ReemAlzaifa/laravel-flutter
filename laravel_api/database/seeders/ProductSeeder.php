<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'A 15 inch laptop with 16GB RAM and 512GB SSD, good for programming and daily work.',
                'image' => 'https://picsum.photos/id/0/400/300',
            ],
            [
                'name' => 'Headphones',
                'description' => 'Wireless headphones with noise cancelling and 20 hours of battery life.',
                'image' => 'https://picsum.photos/id/3/400/300',
            ],
            [
                'name' => 'Camera',
                'description' => 'Digital camera with 24MP sensor, suitable for travel and photography beginners.',
                'image' => 'https://picsum.photos/id/250/400/300',
            ],
            [
                'name' => 'Coffee Mug',
                'description' => 'Ceramic coffee mug, 350ml, keeps your coffee warm for a long time.',
                'image' => 'https://picsum.photos/id/30/400/300',
            ],
            [
                'name' => 'Notebook',
                'description' => 'A5 notebook with 200 pages, perfect for taking notes in lectures.',
                'image' => 'https://picsum.photos/id/24/400/300',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
