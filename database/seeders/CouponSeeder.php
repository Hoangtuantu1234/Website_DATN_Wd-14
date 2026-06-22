<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('coupons')->insert([
            [
                'id' => 1,
                'code' => 'WELCOME20',
                'type' => 'percent',
                'value' => '20.00',
                'min_order_amount' => '100000.00',
                'max_uses' => 100,
                'used_count' => 0,
                'starts_at' => NULL,
                'expires_at' => '2026-09-21 13:31:54',
                'is_active' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
