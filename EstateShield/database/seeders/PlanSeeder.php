<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $plans=Plan::create([
            'name' => 'Basic',
            'amount' => '1200',
            'details' => 'Establish a thorough blueprint for distributing your assets, stipulating your instructions for medical care during times of need, and nominating guardians to care for your children. Your eStateShiled includes tailored USVI-specific legal documents that reflect your wishes.',
            'plan_type' => 'full payment',
            'payment_months' => 0
        ]);
        $plans=Plan::create([
            'name' => 'Premium',
            'amount' => '3000',
            'details' => 'Our most comprehensive and complete plan to protect your assets and those you love. Control your assets and ease the burden on your family by avoiding the complexity, time delays, costs and loss of privacy of probate court procedures.',
            'plan_type' => 'full payment',
            'payment_months' => 0
        ]);
        $plans=Plan::create([
            'name' => 'Will',
            'amount' => '690',
            'details' => 'Our most comprehensive and complete plan to protect your assets and those you love. Control your assets and ease the burden on your family by avoiding the complexity, time delays, costs and loss of privacy of probate court procedures.',
            'plan_type' => '6 months Installments',
            'payment_months' => 6,
            'status' => 'inactive',
            // 'price_id' => 'price_1O9MXmDEynyFfDVQShl4r0Di',
        ]);
        $plans=Plan::create([
            'name' => 'Will ',
            'amount' => '750',
            'details' => 'Our most comprehensive and complete plan to protect your assets and those you love. Control your assets and ease the burden on your family by avoiding the complexity, time delays, costs and loss of privacy of probate court procedures.',
            'plan_type' => '12 month installment',
            'payment_months' => 12,
            'status' => 'inactive',
            // 'price_id' => 'price_1O9MaXDEynyFfDVQLQml99qw',
        ]);
        $plans=Plan::create([
            'name' => 'Trust ',
            'amount' => '1725',
            'details' => 'Our most comprehensive and complete plan to protect your assets and those you love. Control your assets and ease the burden on your family by avoiding the complexity, time delays, costs and loss of privacy of probate court procedures.',
            'plan_type' => '6 months Installments',
            'payment_months' => 6,
            'status' => 'inactive',
            // 'price_id' => 'price_1O9MdDDEynyFfDVQVztPhX6w',
        ]);
        $plans=Plan::create([
            'name' => 'Trust',
            'amount' => '1875',
            'details' => 'Our most comprehensive and complete plan to protect your assets and those you love. Control your assets and ease the burden on your family by avoiding the complexity, time delays, costs and loss of privacy of probate court procedures.',
            'plan_type' => '12 month installment',
            'payment_months' => 12,
            'status' => 'inactive',
            // 'price_id' => 'price_1O9MtpDEynyFfDVQYJw47png',
        ]);
        $plans=Plan::create([
            'name' => 'One Time',
            'amount' => '600',
            'details' => 'Full',
            'plan_type' => 'one_time',
            'payment_months' => 1,
            'price_id' => '',
        ]);
        $plans=Plan::create([
            'name' => 'Monthly',
            'amount' => '21',
            'details' => 'monthly subscription',
            'plan_type' => 'monthly',
            'payment_months' => 1,
            'price_id' => '',
        ]);
        $plans=Plan::create([
            'name' => 'Yearly',
            'amount' => '240',
            'details' => 'yearly subscription',
            'plan_type' => 'yearly',
            'payment_months' => 12,
            'price_id' => '',
        ]);
    }
}
