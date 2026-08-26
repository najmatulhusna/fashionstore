<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $tops = Category::where('name', 'Tops')->first()->id;
        $bottoms = Category::where('name', 'Bottoms')->first()->id;
        $dresses = Category::where('name', 'Dresses')->first()->id;
        $outerwear = Category::where('name', 'Outerwear')->first()->id;
        $accessories = Category::where('name', 'Accessories')->first()->id;

        $products = [
            ['name' => 'Basic T-Shirt', 'price' => 89000, 'stock_quantity' => 100, 'category_id' => $tops],
            ['name' => 'Oversized Shirt', 'price' => 149000, 'stock_quantity' => 60, 'category_id' => $tops],
            ['name' => 'Crop Top', 'price' => 99000, 'stock_quantity' => 80, 'category_id' => $tops],
            ['name' => 'Wide Leg Jeans', 'price' => 259000, 'stock_quantity' => 40, 'category_id' => $bottoms],
            ['name' => 'Cargo Pants', 'price' => 229000, 'stock_quantity' => 50, 'category_id' => $bottoms],
            ['name' => 'Denim Skirt', 'price' => 189000, 'stock_quantity' => 35, 'category_id' => $bottoms],
            ['name' => 'Floral Midi Dress', 'price' => 279000, 'stock_quantity' => 25, 'category_id' => $dresses],
            ['name' => 'Knit Cardigan', 'price' => 219000, 'stock_quantity' => 45, 'category_id' => $outerwear],
            ['name' => 'Denim Jacket', 'price' => 349000, 'stock_quantity' => 30, 'category_id' => $outerwear],
            ['name' => 'Tote Bag', 'price' => 129000, 'stock_quantity' => 70, 'category_id' => $accessories],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
