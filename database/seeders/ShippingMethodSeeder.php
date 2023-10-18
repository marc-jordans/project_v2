<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('shipping_methods')->insert([
            [
                'shipping_title' => 'Standard Shipping',
                'shipping_rate' => 10,
                'shipping_days' => 3,
                'shipping_stripe_id' => 'shr_1NuEjkGbHg73DcWEqPHUG78B',
                'shipping_display_order' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'shipping_title' => 'Express Shipping',
                'shipping_rate' => 13,
                'shipping_days' => 1,
                'shipping_stripe_id' => 'shr_1NuEmbGbHg73DcWEVdxVDSgd',
                'shipping_display_order' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'shipping_title' => 'Free Standard Shipping',
                'shipping_rate' => 0,
                'shipping_days' => 1,
                'shipping_stripe_id' => null,
                'shipping_display_order' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'shipping_title' => 'Free Express Shipping',
                'shipping_rate' => 0,
                'shipping_days' => 2,
                'shipping_stripe_id' => null,
                'shipping_display_order' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
        ]);

        DB::table('shipping_rules')->insert([
            [
                'group_id' => 1,
                'shipping_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'group_id' => 1,
                'shipping_id' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'group_id' => 4,
                'shipping_id' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
        ]);
    }
}
