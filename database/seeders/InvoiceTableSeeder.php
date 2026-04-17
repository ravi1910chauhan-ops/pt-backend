<?php
namespace Database\Seeders;

use App\Models\Invoice\Invoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceTableSeeder extends Seeder
{
    public const TOTAL_ITEMS = 5;

    public const INVOICE_1 = 1;
    public const INVOICE_2 = 2;
    public const INVOICE_3 = 3;
    public const INVOICE_4 = 4;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            for ($i = 1; $i<=self::TOTAL_ITEMS; $i++) {
                $id = $i;
                Invoice::create([
                    'id' => $id,
                    'warehouse_id' => mt_rand(1, count(WarehouseTableSeeder::WAREHOUSE_ITEMS)),
                    'buyer_id' => UsersTableSeeder::USER_BUYER,
                    'status' => mt_rand(Invoice::STATUS_SALES_ORDER, Invoice::STATUS_COMPLETE),
                    'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
                    'due_date' => time(),
                    'notes' => 'Lorem ipsum',
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);

                DB::table('invoice_items')->insert(
                    [
                        [
                            'invoice_id' => $id,
                            'item_id' => ItemTableSeeder::ITEM_1,
                            'quantity' => mt_rand(1, 3),
                            'price' => mt_rand(100, 1000),
                            'created_at' => time(),
                            'updated_at' => time(),
                        ],
                    ]
                );
            }
    }
}
