<?php
namespace Database\Seeders;

use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseTableSeeder extends Seeder
{

    public const WAREHOUSE_1 = 1;
    public const WAREHOUSE_2 = 2;
    public const WAREHOUSE_3 = 3;
    public const WAREHOUSE_4 = 4;

    public const WAREHOUSE_ITEMS = [
        self::WAREHOUSE_1,
        self::WAREHOUSE_2,
        self::WAREHOUSE_3,
        self::WAREHOUSE_4,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $data = [
                //"(`id`, `warehouse_id`, `wholesale`, `default`, `private`, `virtual`, `default_wholesale`, `address`, `address2`, `apt`, `city`, `state`, `country`, `zip`, `total_items`, `total_cost`, `status`, `created_at`, `updated_at`)",
                "(51,	'1',	1,	0,	0,	0,	0,	'Test1',	NULL,	'111',	'test',	'AZ',	'US',	'12345',	NULL,	NULL,	1,	1641907752,	1641907752)",
                "(52,	'2',	0,	0,	0,	0,	0,	'Test2',	NULL,	'2222',	'test2',	'FL',	'US',	'12345',	NULL,	NULL,	1,	1641907778,	1641907778)",
                "(53,	'3',	0,	0,	0,	0,	0,	'Test3',	NULL,	'3333',	'test3',	'IN',	'US',	'12345',	NULL,	NULL,	1,	1641907807,	1641907807)",
                "(54,	'4',	1,	0,	0,	0,	0,	'Test4',	NULL,	'4444',	'test4',	'MI',	'US',	'44444',	NULL,	NULL,	1,	1641907838,	1641907838)",
            ];
            foreach ($data as $index => $item) {
                $items = array_map('trim', explode(',', trim($item,'\(\)')));
                Warehouse::create([
                    'id' => trim($items[1], "'"),
                    'warehouse_id' => trim($items[1], "'"),
                    'wholesale' => $items[2],
                    'default' => (bool)$items[3],
                    'private' => (bool)$items[4],
                    'virtual' => (bool)$items[5],
                    'default_wholesale' => (bool)$items[6],
                    'address' => trim($items[7], "'"),
                    'address2' => trim($items[8], "'"),
                    'apt' => trim($items[9], "'"),
                    'city' => trim($items[10], "'"),
                    'state' => trim($items[11], "'"),
                    'country' => trim($items[12], "'"),
                    'zip' => trim($items[13], "'"),
                    'total_items' => (int)$items[14],
                    'total_cost' => (float)$items[15],
                    'status' => (int)$items[16],
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }
    }
}
