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
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => null,
                'max_uses' => 100,
                'used_count' => 15,
                'starts_at' => now()->subMonth(),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'SAVE20',
                'type' => 'fixed',
                'value' => 20,
                'min_order_amount' => 100,
                'max_uses' => 50,
                'used_count' => 8,
                'starts_at' => now()->subDays(15),
                'expires_at' => now()->addMonth(),
                'is_active' => true,
            ],
            [
                'code' => 'FLASH50',
                'type' => 'percentage',
                'value' => 50,
                'min_order_amount' => 200,
                'max_uses' => 20,
                'used_count' => 20,
                'starts_at' => now()->subDays(30),
                'expires_at' => now()->subDays(1),
                'is_active' => false,
            ],
            [
                'code' => 'FREESHIP',
                'type' => 'fixed',
                'value' => 15,
                'min_order_amount' => 50,
                'max_uses' => 200,
                'used_count' => 45,
                'starts_at' => now()->subDays(5),
                'expires_at' => now()->addMonths(2),
                'is_active' => true,
            ],
            [
                'code' => 'VIP25',
                'type' => 'percentage',
                'value' => 25,
                'min_order_amount' => 150,
                'max_uses' => 10,
                'used_count' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addMonth(),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $data) {
            Coupon::create($data);
        }

        $this->command->info('Coupons seeded successfully.');
    }
}
