<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Branch;
use App\Models\User;
use Spatie\Permission\Models\Role;

class BranchDataSeeder extends Seeder
{
    public function run()
    {
        // Check if role exists or create Cashier
        $cashierRole = Role::firstOrCreate(['name' => 'Cashier']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager']);

        // Insert Branches
        $branch1 = Branch::updateOrCreate(['email' => 'dhaka@pos.com'], [
            'name' => 'Dhaka Main Branch',
            'address' => 'Gulshan 1, Dhaka',
            'phone' => '01711111111',
            'status' => '1'
        ]);

        $branch2 = Branch::updateOrCreate(['email' => 'ctg@pos.com'], [
            'name' => 'Chattogram Branch',
            'address' => 'GEC Circle, Chattogram',
            'phone' => '01822222222',
            'status' => '1'
        ]);

        $branch3 = Branch::updateOrCreate(['email' => 'sylhet@pos.com'], [
            'name' => 'Sylhet Branch',
            'address' => 'Zindabazar, Sylhet',
            'phone' => '01933333333',
            'status' => '1'
        ]);

        // Insert Users for Dhaka
        $user1 = User::updateOrCreate(['email' => 'dhaka.manager@pos.com'], [
            'name' => 'Dhaka Manager',
            'password' => Hash::make('password'),
            'branch_id' => $branch1->id,
            'status' => '1',
            'is_admin' => '1'
        ]);
        $user1->assignRole($managerRole);

        $user2 = User::updateOrCreate(['email' => 'dhaka.cashier@pos.com'], [
            'name' => 'Dhaka Cashier',
            'password' => Hash::make('password'),
            'branch_id' => $branch1->id,
            'status' => '1',
            'is_admin' => '1'
        ]);
        $user2->assignRole($cashierRole);

        // Insert Users for Chattogram
        $user3 = User::updateOrCreate(['email' => 'ctg.manager@pos.com'], [
            'name' => 'CTG Manager',
            'password' => Hash::make('password'),
            'branch_id' => $branch2->id,
            'status' => '1',
            'is_admin' => '1'
        ]);
        $user3->assignRole($managerRole);

        $user4 = User::updateOrCreate(['email' => 'ctg.cashier@pos.com'], [
            'name' => 'CTG Cashier',
            'password' => Hash::make('password'),
            'branch_id' => $branch2->id,
            'status' => '1',
            'is_admin' => '1'
        ]);
        $user4->assignRole($cashierRole);

        // Assign some dummy sales to Dhaka branch
        if (DB::table('sales')->count() > 0) {
            DB::table('sales')->limit(5)->update(['branch_id' => $branch1->id]);
            DB::table('sales')->offset(5)->limit(5)->update(['branch_id' => $branch2->id]);
        }

        echo "Branches and Branch Users created successfully!\n";
    }
}
