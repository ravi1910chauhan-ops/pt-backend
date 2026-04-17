<?php
namespace Database\Seeders;

use App\Models\Inventory\InventoryAdjustment;
use Illuminate\Database\Seeder;

class InventoryAdjustmentTableSeeder extends Seeder
{

    public const INVENTORY_1 = 1;
    public const INVENTORY_2 = 2;
    public const INVENTORY_3 = 3;
    public const INVENTORY_4 = 4;
    public const INVENTORY_5 = 5;
    public const INVENTORY_6 = 6;

    public const INVENTORY_ITEMS = [
        self::INVENTORY_1,
        self::INVENTORY_2,
        self::INVENTORY_3,
        self::INVENTORY_4,
        self::INVENTORY_5,
        self::INVENTORY_6,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $data = [
                //"(`id`, `warehouse_id`, `item_id`, `upc`, `title`, `quantity`, `cost`, `notes`, `created_by`, `created_at`, `updated_at`)",
                "(7,	1,	1,	'400060099172',	'Apple - iPhone 8 256GB - Gold (Verizon)',	25,	2.00000000,	'Test test testets Test test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testets',	1,	1641907991,	1641907991)",
                "(8,	2,	4,	'841667124179',	'Amazon Fire HD 8 Tablet 8\" HD Display with Alexa (7th Generation, 2017 Release) - Canary Yellow - 32GB',	50,	5.00000000,	'Test test testets',	1,	1641908023,	1641908023)",
                "(9,	3,	4,	'841667138091',	'Amazon - Echo Show 5 Smart Display with Alexa - Charcoal',	10,	10.00000000,	'Test test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test',	1,	1641908077,	1641908077)",
                "(11,	4,	3,	'305730154895',	'Advil 200 mg Tablets - 50 Packets of 2 Tablets',	10,	8.00000000,	'Test test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testets',	1,	1641908228,	1641908228)",
                "(12,	1,	2,	'190198471116',	'Apple 10.5-inch iPad Pro Wi-Fi 64GB Silver',	30,	2.00000000,	'Test test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testets',	1,	1641908261,	1641908261)",
                "(13,	3,	2,	'190198471116',	'Apple 10.5-inch iPad Pro Wi-Fi 64GB Silver',	70,	2.00000000,	'Test test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testetsTest test testets',	1,	1641908261,	1641908261)",
            ];
            foreach ($data as $index => $item) {
                $items = array_map('trim', explode(',	', trim($item,'\(\)')));

                InventoryAdjustment::create([
                    'id' => $index + 1,
                    'warehouse_id' => trim($items[1], "'"),
                    'item_id' => trim($items[2], "'"),
                    'quantity' => trim($items[5], "'"),
                    'cost' => trim($items[6], "'"),
                    'notes' => trim($items[7], "'"),
                    'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }
    }
}
