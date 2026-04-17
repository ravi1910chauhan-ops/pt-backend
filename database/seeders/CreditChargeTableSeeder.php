<?php
namespace Database\Seeders;

use App\Models\CreditCharge\CreditCharge;
use Illuminate\Database\Seeder;

class CreditChargeTableSeeder extends Seeder
{
    public const TOTAL_ITEMS = 4;

    public const CREDI_CHARGE_1 = 1;
    public const CREDI_CHARGE_2 = 2;
    public const CREDI_CHARGE_3 = 3;
    public const CREDI_CHARGE_4 = 4;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $faker = DatabaseSeeder::createFaker();

            for ($i = 1; $i<=self::TOTAL_ITEMS; $i++) {
                $id = $i;
                CreditCharge::create([
                    'id' => $id,
                    'buyer_id' => UsersTableSeeder::USER_BUYER,
                    'type' => array_rand([CreditCharge::TYPE_CHARGE, CreditCharge::TYPE_CREDIT]),
                    'amount' => random_int(10, 1000),
                    'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
                    'notes' => $faker->realText,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }
    }
}
