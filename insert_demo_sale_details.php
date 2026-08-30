<?php
use App\Models\SaleDetail;
use App\Models\Sale;
use App\Models\Product;

// Ensure we have a sale
$sale = Sale::first();
if (!$sale) {
    echo "Please insert a sale first.\n";
    exit;
}

// Ensure we have some products
$product1 = Product::first();
if (!$product1) {
    $product1 = new Product();
    $product1->name_product = 'Demo Product A';
    $product1->selling_price = '90';
    $product1->save();
}

$product2 = Product::skip(1)->first();
if (!$product2) {
    $product2 = new Product();
    $product2->name_product = 'Demo Product B';
    $product2->selling_price = '80';
    $product2->save();
}

SaleDetail::truncate(); // Clear existing

SaleDetail::create([
    'sales_id' => $sale->id,
    'product_id' => $product1->id,
    'selling_price' => '90',
    'amount' => '100',
    'discount' => '5',
    'subtotal' => '150'
]);

SaleDetail::create([
    'sales_id' => $sale->id,
    'product_id' => $product2->id,
    'selling_price' => '80',
    'amount' => '60',
    'discount' => '4',
    'subtotal' => '100'
]);

echo "Demo sale details inserted successfully!\n";
