<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class GrocerySeeder extends Seeder
{
    public function run(): void
    {
        // Clear old data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Realistic Grocery Categories
        $categories = [
            'Fruits & Vegetables',
            'Dairy & Eggs',
            'Bakery',
            'Meat & Seafood',
            'Beverages',
            'Snacks',
            'Pantry Staples'
        ];
        
        $createdCategories = [];
        foreach ($categories as $catName) {
            $createdCategories[$catName] = Category::create(['category_name' => $catName]);
        }

        // Realistic Grocery Products mapped to Categories
        $groceryProducts = [
            'Fruits & Vegetables' => ['Fresh Bananas (1 Dozen)', 'Fuji Apples (1 kg)', 'Organic Carrots (500g)', 'Red Onions (1 kg)', 'Fresh Spinach (1 Bunch)'],
            'Dairy & Eggs' => ['Whole Milk (1 L)', 'Farm Fresh Eggs (12 pcs)', 'Cheddar Cheese (200g)', 'Salted Butter (250g)', 'Plain Yogurt (500g)'],
            'Bakery' => ['Whole Wheat Bread', 'White Sandwich Bread', 'Chocolate Chip Cookies (Pack)', 'Croissants (4 pcs)'],
            'Meat & Seafood' => ['Chicken Breast (1 kg)', 'Beef Minced (500g)', 'Fresh Salmon Fillet (300g)', 'Mutton Bone-in (1 kg)'],
            'Beverages' => ['Orange Juice (1 L)', 'Coca Cola (1.5 L)', 'Green Tea Bags (50 pcs)', 'Mineral Water (6x 1.5 L)', 'Instant Coffee (100g)'],
            'Snacks' => ['Potato Chips (Classic)', 'Salted Peanuts (200g)', 'Dark Chocolate Bar', 'Mixed Nuts (150g)'],
            'Pantry Staples' => ['Basmati Rice (5 kg)', 'Sunflower Oil (2 L)', 'All Purpose Flour (1 kg)', 'Refined Sugar (1 kg)', 'Pink Himalayan Salt (500g)']
        ];

        $productCounter = 1;

        foreach ($groceryProducts as $catName => $products) {
            $category = $createdCategories[$catName];
            
            foreach ($products as $productName) {
                $purchase_price = rand(50, 300);
                $selling_price = $purchase_price + rand(20, 100);

                Product::create([
                    'category_id' => $category->id,
                    'product_code' => 'GROC-' . str_pad($productCounter, 4, '0', STR_PAD_LEFT),
                    'name_product' => $productName,
                    'brand' => 'Local Brand ' . chr(rand(65, 75)),
                    'purchase_price' => $purchase_price,
                    'selling_price' => $selling_price,
                    'discount' => rand(0, 10),
                    'stock' => rand(20, 150)
                ]);

                $productCounter++;
            }
        }
    }
}
