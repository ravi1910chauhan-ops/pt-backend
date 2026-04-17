<?php
namespace Database\Seeders;

use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReceivingTableSeeder extends Seeder
{
    public const TOTAL_ITEMS = 5;

    public const ITEM_1 = 1;
    public const ITEM_2 = 2;
    public const ITEM_3 = 3;
    public const ITEM_4 = 4;
    public const ITEM_5 = 5;

    public const ITEMS = [
        self::ITEM_1,
        self::ITEM_2,
        self::ITEM_3,
        self::ITEM_4,
        self::ITEM_5,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            for ($i = 1; $i<=self::TOTAL_ITEMS; $i++) {
                $id = $i;
                Receipt::create([
                    'id' => $id,
                    'receipt_type' => mt_rand(1, 2),
                    'delivery_method' => mt_rand(1, 2),
                    'warehouse_id' => mt_rand(1, count(WarehouseTableSeeder::WAREHOUSE_ITEMS)),
                    'buyer_id' => UsersTableSeeder::USER_BUYER,
                    'status' => mt_rand(1, 2),
                    'created_by' => UsersTableSeeder::USER_BUYER,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);

                DB::table('receipt_items')->insert(
                    [
                        [
                            'receipt_id' => $id,
                            'item_id' => mt_rand(1, ItemTableSeeder::TOTAL_ITEMS),
                            'received_qty' => mt_rand(1, 10),
                            'cost' => mt_rand(100, 1000),
                            'created_at' => time(),
                            'updated_at' => time(),
                        ],
                    ]
                );
            }

            $receiptRandomUser = Receipt::query()->where('id', 1)->first();
            $receiptBuyer = Receipt::query()->where('id', 2)->first();

            TrackingNumber::query()->latest('id')->update(['receipt_id' => $receiptRandomUser->id]);
            TrackingNumber::query()->latest('id')->update(['receipt_id' => $receiptBuyer->id]);

            for ($i = 1; $i<=2; $i++) {
                DB::table('receipt_items')->insert(
                    [
                        [
                            'receipt_id' => $receiptRandomUser->id,
                            'item_id' => $i,
                            'received_qty' => mt_rand(1, 10),
                            'cost' => mt_rand(100, 1000),
                            'created_at' => time(),
                            'updated_at' => time(),
                        ],
                    ]
                );

                DB::table('receipt_items')->insert(
                    [
                        [
                            'receipt_id' => $receiptBuyer->id,
                            'item_id' => $i,
                            'received_qty' => mt_rand(1, 10),
                            'cost' => mt_rand(100, 1000),
                            'created_at' => time(),
                            'updated_at' => time(),
                        ],
                    ]
                );
            }
    }
}
