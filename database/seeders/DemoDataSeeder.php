<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Categories
        $categories = ['Electronics', 'Clothing', 'Groceries', 'Furniture', 'Toys'];
        $createdCategories = [];

        foreach ($categories as $cat) {
            $createdCategories[] = Category::create([
                'category_name' => $cat
            ]);
        }

        // Insert Products
        for ($i = 1; $i <= 20; $i++) {
            $randomCategory = $createdCategories[array_rand($createdCategories)];
            $purchase_price = rand(100, 500);
            $selling_price = $purchase_price + rand(50, 200);

            Product::create([
                'category_id' => $randomCategory->id,
                'product_code' => 'PROD-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name_product' => 'Demo Product ' . $i,
                'brand' => 'Brand ' . chr(rand(65, 90)),
                'purchase_price' => $purchase_price,
                'selling_price' => $selling_price,
                'discount' => rand(0, 15),
                'stock' => rand(10, 100)
            ]);
        }
    }
}
