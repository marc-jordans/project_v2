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
                'shipping_title' => '1 Day Shipping',
                'shipping_rate' => 10,
                'shipping_days' => 1,
                'shipping_stripe_id' => 'shr_1OKwvkGRhPIKMtKb5BlSterr',
                'shipping_display_order' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'shipping_title' => '2 Day Shipping',
                'shipping_rate' => 8,
                'shipping_days' => 2,
                'shipping_stripe_id' => 'shr_1OKwwfGRhPIKMtKbajMmNFZ4',
                'shipping_display_order' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'shipping_title' => 'Same Day Shipping',
                'shipping_rate' => 13,
                'shipping_days' => 1,
                'shipping_stripe_id' => 'shr_1OL7KBGRhPIKMtKbprlcwmJt',
                'shipping_display_order' => 4,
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
                'shipping_id' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
        ]);
    }
}
