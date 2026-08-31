<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CustomerGroup;
use App\Models\Member;
use App\Models\Sale;
use App\Models\CustomerPayment;
use App\Models\User;

// Users
$user = User::first();

// Create Customer Groups
$groups = [
    ['name' => 'Regular', 'discount_percent' => 0],
    ['name' => 'VIP', 'discount_percent' => 10],
    ['name' => 'Wholesale', 'discount_percent' => 15],
    ['name' => 'Corporate', 'discount_percent' => 20],
];

foreach ($groups as $g) {
    CustomerGroup::updateOrCreate(['name' => $g['name']], $g);
}

$vipGroup = CustomerGroup::where('name', 'VIP')->first();
$wholesaleGroup = CustomerGroup::where('name', 'Wholesale')->first();

// Update existing Member or create new CRM Customer
$member1 = Member::firstOrCreate(
    ['code_member' => 'CUST-001'],
    ['name_member' => 'John Doe', 'telefone' => '111-222-3333']
);
$member1->update([
    'customer_group_id' => $vipGroup->id,
    'email' => 'john@example.com',
    'credit_limit' => 5000,
    'due_balance' => 0
]);

$member2 = Member::firstOrCreate(
    ['code_member' => 'CUST-002'],
    ['name_member' => 'Acme Wholesale', 'telefone' => '999-888-7777']
);
$member2->update([
    'customer_group_id' => $wholesaleGroup->id,
    'email' => 'contact@acmewholesale.com',
    'credit_limit' => 20000,
    'due_balance' => 1000 // Initial previous balance
]);

// Create a Credit Sale for member2
$sale = Sale::create([
    'member_id' => $member2->id,
    'total_item' => 50,
    'total_price' => 5000,
    'discount' => 750, // 15% wholesale discount
    'accepted' => 1,
    'user_id' => $user->id ?? 1,
    'tax_amount' => 0,
    'payment_method' => 'Credit',
    'tendered_amount' => 1000, // They paid 1000 upfront
    'change_amount' => 0,
    'due_amount' => 3250, // 5000 - 750 (discount) - 1000 (tendered) = 3250
    'status' => 'Completed',
    'return_status' => 'None'
]);

// Update member due balance
$member2->increment('due_balance', 3250);

// Create a Customer Payment History
CustomerPayment::create([
    'member_id' => $member2->id,
    'sale_id' => $sale->id,
    'amount' => 1000,
    'payment_method' => 'Bank Transfer',
    'payment_date' => now()->format('Y-m-d'),
    'notes' => 'Upfront payment for sale #'.$sale->id,
    'created_by' => $user->id ?? 1
]);

echo "CRM Demo Data inserted successfully!\n";
