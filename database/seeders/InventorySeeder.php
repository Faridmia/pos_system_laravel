<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : null;

        // Ensure we have some products
        $products = [];
        for ($i = 1; $i <= 3; $i++) {
            $products[] = Product::create([
                'name_product' => 'Inventory Demo Product ' . $i,
                'product_code' => 'INV-00' . $i,
                'purchase_price' => rand(50, 100),
                'selling_price' => rand(120, 200),
                'stock' => 0, // start with 0, we'll add via movements
                'min_stock' => rand(10, 20),
            ]);
        }

        // Add an out-of-stock product
        Product::create([
            'name_product' => 'Inventory Demo Out of Stock',
            'product_code' => 'INV-OOS',
            'purchase_price' => 50,
            'selling_price' => 100,
            'stock' => 0,
            'min_stock' => 5,
        ]);

        foreach ($products as $product) {
            // 1. Opening Stock
            $openingQty = rand(50, 100);
            $product->stock = $openingQty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'movement_type' => 'opening',
                'quantity' => $openingQty,
                'reference_type' => 'Manual',
                'reason' => 'Initial Setup',
                'created_by' => $adminId,
            ]);

            // 2. Stock In (Purchase)
            $inQty = rand(20, 50);
            $product->stock += $inQty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'movement_type' => 'in',
                'quantity' => $inQty,
                'reference_type' => 'Purchase',
                'reference_id' => rand(1000, 9999),
                'reason' => 'Supplier Delivery',
                'created_by' => $adminId,
            ]);

            // 3. Stock Out (Sale)
            $outQty = rand(10, 30);
            $product->stock -= $outQty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'movement_type' => 'out',
                'quantity' => -$outQty,
                'reference_type' => 'Sale',
                'reference_id' => rand(1000, 9999),
                'reason' => 'Customer Order',
                'created_by' => $adminId,
            ]);

            // 4. Adjustment
            $adjQty = rand(-5, 5); // can be negative or positive
            $product->stock += $adjQty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'movement_type' => 'adjustment',
                'quantity' => $adjQty,
                'reference_type' => 'Manual',
                'reason' => 'Inventory Audit',
                'created_by' => $adminId,
            ]);
        }
    }
}
