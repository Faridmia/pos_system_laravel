<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expense;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $expenses = [
            ['description' => 'Office Rent', 'amount' => 500.00],
            ['description' => 'Electricity Bill', 'amount' => 150.00],
            ['description' => 'Internet Bill', 'amount' => 50.00],
            ['description' => 'Staff Snacks', 'amount' => 30.50],
            ['description' => 'Stationery', 'amount' => 20.00],
            ['description' => 'Marketing', 'amount' => 200.00],
            ['description' => 'Software Subscription', 'amount' => 100.00],
            ['description' => 'Cleaning Service', 'amount' => 80.00],
            ['description' => 'Transportation', 'amount' => 45.00],
            ['description' => 'Maintenance', 'amount' => 120.00],
        ];

        foreach ($expenses as $expense) {
            Expense::create($expense);
        }
    }
}
