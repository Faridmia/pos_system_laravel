<?php
use App\Models\Sale;
use App\Models\Member;
use App\Models\User;

$member = Member::first();
if (!$member) {
    $member = new Member();
    $member->name_member = 'Demo Member';
    $member->address = '123 Demo St';
    $member->telefone = '555-1234';
    $member->save();
}

$user = User::first();
if (!$user) {
    $user = new User();
    $user->name = 'Demo User';
    $user->email = 'demo@example.com';
    $user->password = bcrypt('password');
    $user->save();
}

Sale::truncate(); // Clear existing

Sale::create([
    'member_id' => $member->id,
    'total_item' => 66,
    'total_price' => 308,
    'discount' => 55,
    'accepted' => 'Yes',
    'user_id' => $user->id
]);

Sale::create([
    'member_id' => $member->id,
    'total_item' => 32,
    'total_price' => 78,
    'discount' => 27,
    'accepted' => 'Yes',
    'user_id' => $user->id
]);

Sale::create([
    'member_id' => $member->id,
    'total_item' => 3,
    'total_price' => 40,
    'discount' => 30,
    'accepted' => 'No',
    'user_id' => $user->id
]);

echo "Demo sales inserted successfully!\n";
