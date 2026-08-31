<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PosDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert Brands
        $brands = [
            ['name' => 'Apple', 'description' => 'Apple Inc. Electronics'],
            ['name' => 'Samsung', 'description' => 'Samsung Electronics'],
            ['name' => 'Nike', 'description' => 'Nike Sports and Apparel'],
            ['name' => 'Coca-Cola', 'description' => 'Beverages'],
            ['name' => 'Sony', 'description' => 'Sony Corporation'],
        ];
        foreach ($brands as $brand) {
            \App\Models\Brand::updateOrCreate(['name' => $brand['name']], $brand);
        }

        // Insert Units
        $units = [
            ['name' => 'Piece', 'short_name' => 'pcs'],
            ['name' => 'Kilogram', 'short_name' => 'kg'],
            ['name' => 'Box', 'short_name' => 'box'],
            ['name' => 'Liter', 'short_name' => 'L'],
        ];
        foreach ($units as $unit) {
            \App\Models\Unit::updateOrCreate(['name' => $unit['name']], $unit);
        }

        // Make sure a category exists
        $category = \App\Models\Category::firstOrCreate(['category_name' => 'General Electronics']);

        // Insert Products
        $products = [
            [
                'category_id' => $category->id,
                'unit_id' => \App\Models\Unit::where('short_name', 'pcs')->first()->id,
                'brand_id' => \App\Models\Brand::where('name', 'Apple')->first()->id,
                'product_code' => 'APL-12345',
                'sku' => '8809123456789', // EAN-13 style
                'name_product' => 'Apple iPhone 15 Pro Max',
                'purchase_price' => 1050,
                'selling_price' => 1199,
                'discount' => 5,
                'stock' => 25,
            ],
            [
                'category_id' => $category->id,
                'unit_id' => \App\Models\Unit::where('short_name', 'pcs')->first()->id,
                'brand_id' => \App\Models\Brand::where('name', 'Sony')->first()->id,
                'product_code' => 'SNY-99887',
                'sku' => '8809123459999',
                'name_product' => 'Sony PlayStation 5',
                'purchase_price' => 450,
                'selling_price' => 499,
                'discount' => 0,
                'stock' => 10,
            ],
            [
                'category_id' => $category->id,
                'unit_id' => \App\Models\Unit::where('short_name', 'pcs')->first()->id,
                'brand_id' => \App\Models\Brand::where('name', 'Samsung')->first()->id,
                'product_code' => 'SAM-44556',
                'sku' => '8809123454444',
                'name_product' => 'Samsung Galaxy S24 Ultra',
                'purchase_price' => 1100,
                'selling_price' => 1299,
                'discount' => 10,
                'stock' => 30,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::updateOrCreate(['product_code' => $product['product_code']], $product);
        }
    }
}
