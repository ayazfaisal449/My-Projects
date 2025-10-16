<?php

namespace Database\Seeders;

use App\Models\PayType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PayTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payTypes = ['Regular', 'Overtime', 'Commission', 'Bonus', 'Holiday', 'Allowance'];
        foreach ($payTypes as $payType) {
            PayType::create([
                'pay_type' => $payType,
            ]);
        }
    }
}
