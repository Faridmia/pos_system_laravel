<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Member::create([
                'code_member' => 'MEM' . rand(10000, 99999),
                'name_member' => 'Demo Member ' . $i,
                'address' => '123 Demo Street, Suite ' . $i,
                'telefone' => '017000000' . str_pad($i, 2, '0', STR_PAD_LEFT)
            ]);
        }
    }
}
