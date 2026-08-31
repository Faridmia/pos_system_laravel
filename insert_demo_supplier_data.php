<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use App\Models\SupplierPayment;
use App\Models\User;

$user = User::first();
if (!$user) {
    $user = User::create([
        'name' => 'Demo User',
        'email' => 'demo_admin@example.com',
        'password' => bcrypt('password')
    ]);
}

$product = Product::first();

// Supplier with Dues
$supplier3 = Supplier::create([
    'supplier_name' => 'Dues Tech',
    'supplier_telephone' => '111-222-3333',
    'supplier_address' => '789 Dues St',
    'due_balance' => 500
]);

// Purchase that created the due
$purchaseDue = Purchase::create([
    'type' => 'purchase',
    'status' => 'completed',
    'supplier_id' => $supplier3->id,
    'total_item' => 10,
    'price' => 1000,
    'discount' => 0,
    'net_discount' => 0,
    'total_price' => 1000,
    'paid_amount' => 500,
    'due_amount' => 500
]);

if ($product) {
    PurchaseDetail::create([
        'purchase_id' => $purchaseDue->id,
        'product_id' => $product->id,
        'purchase_price' => 100,
        'amount' => 10,
        'subtotal' => 1000
    ]);
}

// Supplier Payment History
SupplierPayment::create([
    'supplier_id' => $supplier3->id,
    'purchase_id' => $purchaseDue->id,
    'amount' => 500,
    'payment_method' => 'Cash',
    'payment_date' => now()->subDays(2)->format('Y-m-d'),
    'notes' => 'Partial payment for purchase',
    'created_by' => $user->id
]);


// Purchase Order (Empty/Pending)
$purchaseOrder = Purchase::create([
    'type' => 'order',
    'status' => 'pending',
    'supplier_id' => $supplier3->id,
    'total_item' => 20,
    'price' => 2000,
    'discount' => 0,
    'net_discount' => 0,
    'total_price' => 2000,
    'paid_amount' => 0,
    'due_amount' => 2000
]);

if ($product) {
    PurchaseDetail::create([
        'purchase_id' => $purchaseOrder->id,
        'product_id' => $product->id,
        'purchase_price' => 100,
        'amount' => 20,
        'subtotal' => 2000
    ]);
}

echo "Supplier dues, payment history, and purchase orders demo data inserted!\n";
