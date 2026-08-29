<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Models\Product;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        if ($suppliers->count() == 0 || $products->count() == 0) {
            $this->command->info('Please seed Suppliers and Products first.');
            return;
        }

        // Create 5 Demo Purchases
        for ($i = 1; $i <= 5; $i++) {
            $supplier = $suppliers->random();
            $discount_percent = rand(5, 15);

            $purchase = Purchase::create([
                'supplier_id' => $supplier->id,
                'discount' => $discount_percent,
                'total_item' => 0,
                'price' => 0,
                'net_discount' => 0,
                'total_price' => 0,
            ]);

            $total_item = 0;
            $price = 0;

            // Create 2-5 Details for each purchase
            $num_details = rand(2, 5);
            for ($j = 0; $j < $num_details; $j++) {
                $product = $products->random();
                $amount = rand(5, 20);
                $purchase_price = $product->purchase_price;
                $subtotal = $amount * $purchase_price;

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'amount' => $amount,
                    'purchase_price' => $purchase_price,
                    'subtotal' => $subtotal
                ]);

                $total_item += $amount;
                $price += $subtotal;
            }

            // Update Purchase totals
            $net_discount = ($discount_percent / 100) * $price;
            $total_price = $price - $net_discount;

            $purchase->update([
                'total_item' => $total_item,
                'price' => $price,
                'net_discount' => $net_discount,
                'total_price' => $total_price
            ]);
        }
    }
}
