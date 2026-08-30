<?php
use App\Models\Product;

// Update first product to Walter Barnes
$product1 = Product::first();
if ($product1) {
    $product1->name_product = 'Walter Barnes';
    $product1->save();
}

// Update second product to Zachery Bates
$product2 = Product::skip(1)->first();
if ($product2) {
    $product2->name_product = 'Zachery Bates';
    $product2->save();
}

echo "Names updated successfully!\n";
