<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;

// Ensure we have at least one product
$product = Product::first();
if (!$product) {
    $product = new Product();
    $product->name = 'Demo Product';
    $product->code = 'PROD-001';
    $product->purchase_price = 100;
    $product->sale_price = 150;
    $product->stock = 0;
    $product->save();
}

$supplier1 = Supplier::create([
    'supplier_name' => 'Acme Corp',
    'supplier_telephone' => '123-456-7890',
    'supplier_address' => '123 Acme St, NY',
    'due_balance' => 0
]);

$supplier2 = Supplier::create([
    'supplier_name' => 'Global Tech',
    'supplier_telephone' => '987-654-3210',
    'supplier_address' => '456 Global Ave, CA',
    'due_balance' => 0
]);

use Illuminate\Support\Facades\DB;

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
Purchase::truncate();
PurchaseDetail::truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$purchase1 = Purchase::create([
    'type' => 'Purchase',
    'status' => 'Completed',
    'supplier_id' => $supplier1->id,
    'total_item' => 10,
    'price' => 1000,
    'discount' => 0,
    'net_discount' => 0,
    'total_price' => 1000,
    'paid_amount' => 1000,
    'due_amount' => 0
]);

PurchaseDetail::create([
    'purchase_id' => $purchase1->id,
    'product_id' => $product->id,
    'purchase_price' => 100,
    'amount' => 10,
    'subtotal' => 1000
]);

$purchase2 = Purchase::create([
    'type' => 'Purchase',
    'status' => 'Pending',
    'supplier_id' => $supplier2->id,
    'total_item' => 5,
    'price' => 500,
    'discount' => 50,
    'net_discount' => 50,
    'total_price' => 450,
    'paid_amount' => 200,
    'due_amount' => 250
]);

PurchaseDetail::create([
    'purchase_id' => $purchase2->id,
    'product_id' => $product->id,
    'purchase_price' => 100,
    'amount' => 5,
    'subtotal' => 500
]);

echo "Demo suppliers and purchases inserted successfully!\n";
