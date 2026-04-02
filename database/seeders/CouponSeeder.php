<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $samples = [
            [
                'code' => 'WELCOME10',
                'name' => 'Giảm 10% đơn đầu tiên',
                'type' => 'percent',
                'value' => 10,
                'min_subtotal' => 200000,
                'max_discount' => 50000,
                'usage_limit' => 100,
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => true,
            ],
            [
                'code' => 'VIP20',
                'name' => 'Giảm 20% cho đơn từ 500k',
                'type' => 'percent',
                'value' => 20,
                'min_subtotal' => 500000,
                'max_discount' => 150000,
                'usage_limit' => 50,
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => true,
            ],
            [
                'code' => 'SAVE50K',
                'name' => 'Giảm thẳng 50.000đ',
                'type' => 'fixed',
                'value' => 50000,
                'min_subtotal' => 300000,
                'max_discount' => null,
                'usage_limit' => 100,
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => true,
            ],
            [
                'code' => 'SEASON15',
                'name' => 'Ưu đãi 15% mùa vụ (30 ngày)',
                'type' => 'percent',
                'value' => 15,
                'min_subtotal' => 250000,
                'max_discount' => 80000,
                'usage_limit' => 200,
                'starts_at' => $now,
                'ends_at' => $now->copy()->addDays(30),
                'is_active' => true,
            ],
            [
                'code' => 'SALE10',
                'name' => 'Giảm 10% (SALE10)',
                'type' => 'percent',
                'value' => 10,
                'min_subtotal' => null,
                'max_discount' => null,
                'usage_limit' => 1000,
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => true,
            ],
            [
                'code' => 'GIAM50K',
                'name' => 'Giảm 50.000đ (GIAM50K)',
                'type' => 'fixed',
                'value' => 50000,
                'min_subtotal' => null,
                'max_discount' => null,
                'usage_limit' => 1000,
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => true,
            ],
        ];

        foreach ($samples as $s) {
            $code = strtoupper(trim($s['code']));

            Coupon::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $s['name'] ?? null,
                    'type' => $s['type'],
                    'value' => $s['value'] ?? 0,
                    'min_subtotal' => $s['min_subtotal'] ?? null,
                    'max_discount' => $s['type'] === 'percent' ? ($s['max_discount'] ?? null) : null,
                    'usage_limit' => $s['usage_limit'] ?? null,
                    'starts_at' => $s['starts_at'] ?? null,
                    'ends_at' => $s['ends_at'] ?? null,
                    'is_active' => (bool) ($s['is_active'] ?? true),
                ]
            );
        }
    }
}

