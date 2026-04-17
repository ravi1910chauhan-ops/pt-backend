<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deal\Deal;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Deal::create([
            'deal_id' => (string) Str::uuid(),
            'title' => 'Super Discount Deal',
            'cost' => 99.99,
            'commission' => 10.00,
            'in_store' => true,
            'on_sale' => true,
            'location' => 'Los Angeles',
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(10),
        ]);

        Deal::create([
            'deal_id' => (string) Str::uuid(),
            'title' => 'Limited Time Offer',
            'cost' => 49.99,
            'commission' => 5.00,
            'in_store' => false,
            'on_sale' => true,
            'location' => 'New York',
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(5),
        ]);
    }
}
