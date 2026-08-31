<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SalesReturn;
use App\Models\SalesReturnDetail;
use App\Models\User;

class SalesReturnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there is at least one admin user
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin' . rand(1, 100) . '@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Create a few members
        $members = [];
        for ($i = 1; $i <= 3; $i++) {
            $members[] = Member::create([
                'code_member' => 'M' . rand(1000, 9999),
                'name_member' => 'Demo Customer ' . $i,
                'address' => '123 Demo St, City ' . $i,
                'telefone' => '123456789' . $i,
                'wallet_balance' => 0
            ]);
        }

        // Create a few products
        $products = [];
        for ($i = 1; $i <= 5; $i++) {
            $products[] = Product::create([
                'name_product' => 'Demo Product ' . $i,
                'product_code' => 'P' . rand(1000, 9999),
                'purchase_price' => rand(10, 50),
                'selling_price' => rand(60, 150),
                'stock' => rand(50, 100),
                // Add any other required fields with defaults
            ]);
        }

        // 1. Partial Return Demo (Cash)
        $sale1 = Sale::create([
            'member_id' => $members[0]->id,
            'total_item' => 3,
            'total_price' => $products[0]->selling_price * 2 + $products[1]->selling_price * 1,
            'discount' => 0,
            'accepted' => 1,
            'user_id' => $user->id,
            'tax_amount' => 0,
            'payment_method' => 'cash',
            'tendered_amount' => 500,
            'change_amount' => 0,
            'status' => 'completed',
            'return_status' => 'partial'
        ]);

        $detail1_1 = SaleDetail::create([
            'sales_id' => $sale1->id,
            'product_id' => $products[0]->id,
            'selling_price' => $products[0]->selling_price,
            'amount' => 2, // qty
            'discount' => 0,
            'subtotal' => $products[0]->selling_price * 2,
            'returned_quantity' => 1
        ]);

        $detail1_2 = SaleDetail::create([
            'sales_id' => $sale1->id,
            'product_id' => $products[1]->id,
            'selling_price' => $products[1]->selling_price,
            'amount' => 1,
            'discount' => 0,
            'subtotal' => $products[1]->selling_price * 1,
            'returned_quantity' => 0
        ]);

        $return1 = SalesReturn::create([
            'sale_id' => $sale1->id,
            'return_date' => now()->subDays(2),
            'total_return_amount' => $products[0]->selling_price * 1,
            'refund_method' => 'cash',
            'note' => 'Customer changed mind (partial return)',
            'created_by' => $user->id
        ]);

        SalesReturnDetail::create([
            'sales_return_id' => $return1->id,
            'sale_detail_id' => $detail1_1->id,
            'product_id' => $products[0]->id,
            'return_quantity' => 1,
            'unit_price' => $products[0]->selling_price,
            'return_subtotal' => $products[0]->selling_price * 1
        ]);

        // 2. Full Return Demo (Credit)
        $sale2 = Sale::create([
            'member_id' => $members[1]->id,
            'total_item' => 2,
            'total_price' => $products[2]->selling_price * 2,
            'discount' => 0,
            'accepted' => 1,
            'user_id' => $user->id,
            'tax_amount' => 0,
            'payment_method' => 'cash',
            'tendered_amount' => 500,
            'change_amount' => 0,
            'status' => 'completed',
            'return_status' => 'full'
        ]);

        $detail2 = SaleDetail::create([
            'sales_id' => $sale2->id,
            'product_id' => $products[2]->id,
            'selling_price' => $products[2]->selling_price,
            'amount' => 2,
            'discount' => 0,
            'subtotal' => $products[2]->selling_price * 2,
            'returned_quantity' => 2
        ]);

        $return2 = SalesReturn::create([
            'sale_id' => $sale2->id,
            'return_date' => now()->subDays(1),
            'total_return_amount' => $products[2]->selling_price * 2,
            'refund_method' => 'credit',
            'note' => 'Defective item (full return)',
            'created_by' => $user->id
        ]);

        SalesReturnDetail::create([
            'sales_return_id' => $return2->id,
            'sale_detail_id' => $detail2->id,
            'product_id' => $products[2]->id,
            'return_quantity' => 2,
            'unit_price' => $products[2]->selling_price,
            'return_subtotal' => $products[2]->selling_price * 2
        ]);
        
        // Add credit to member wallet
        $members[1]->wallet_balance += $return2->total_return_amount;
        $members[1]->save();

        // 3. Just a regular Sale without returns for the user to try returning
        $sale3 = Sale::create([
            'member_id' => $members[2]->id,
            'total_item' => 5,
            'total_price' => $products[3]->selling_price * 3 + $products[4]->selling_price * 2,
            'discount' => 0,
            'accepted' => 1,
            'user_id' => $user->id,
            'tax_amount' => 0,
            'payment_method' => 'cash',
            'tendered_amount' => 1000,
            'change_amount' => 0,
            'status' => 'completed',
            'return_status' => 'none'
        ]);

        SaleDetail::create([
            'sales_id' => $sale3->id,
            'product_id' => $products[3]->id,
            'selling_price' => $products[3]->selling_price,
            'amount' => 3,
            'discount' => 0,
            'subtotal' => $products[3]->selling_price * 3,
            'returned_quantity' => 0
        ]);

        SaleDetail::create([
            'sales_id' => $sale3->id,
            'product_id' => $products[4]->id,
            'selling_price' => $products[4]->selling_price,
            'amount' => 2,
            'discount' => 0,
            'subtotal' => $products[4]->selling_price * 2,
            'returned_quantity' => 0
        ]);
    }
}
