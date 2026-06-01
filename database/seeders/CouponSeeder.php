<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10',
                'type' => 'percent',
                'value' => 10,
                'min_order_amount' => 500,
                'max_discount' => 200,
                'usage_limit' => 1000,
                'description' => 'Get 10% off on your first order',
                'valid_till' => now()->addYear(),
            ],
            [
                'code' => 'FLAT200',
                'type' => 'flat',
                'value' => 200,
                'min_order_amount' => 1500,
                'max_discount' => 200,
                'usage_limit' => 500,
                'description' => 'Flat ₹200 off on orders above ₹1500',
                'valid_till' => now()->addMonths(6),
            ],
            [
                'code' => 'SAVE20',
                'type' => 'percent',
                'value' => 20,
                'min_order_amount' => 2000,
                'max_discount' => 500,
                'usage_limit' => 200,
                'description' => 'Save 20% on orders above ₹2000',
                'valid_till' => now()->addMonths(3),
            ],
            [
                'code' => 'FASHION15',
                'type' => 'percent',
                'value' => 15,
                'min_order_amount' => 999,
                'max_discount' => 300,
                'usage_limit' => 300,
                'description' => '15% off on fashion products',
                'valid_till' => now()->addMonths(4),
            ],
            [
                'code' => 'TECH500',
                'type' => 'flat',
                'value' => 500,
                'min_order_amount' => 5000,
                'max_discount' => 500,
                'usage_limit' => 100,
                'description' => '₹500 off on electronics above ₹5000',
                'valid_till' => now()->addMonths(2),
            ],
            [
                'code' => 'NEWUSER',
                'type' => 'percent',
                'value' => 25,
                'min_order_amount' => 299,
                'max_discount' => 400,
                'usage_limit' => 2000,
                'description' => 'Special 25% off for new users',
                'valid_till' => now()->addYear(),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create(array_merge($coupon, [
                'is_active' => true,
                'used_count' => 0,
            ]));
        }
    }
}
