<?php
namespace Database\Seeders;

use App\Models\Payment\Payment;
use Illuminate\Database\Seeder;

class PaymentTableSeeder extends Seeder
{
    public const TOTAL_PAYMENTS = 4;

    public const PAYMENT_1 = 1;
    public const PAYMENT_2 = 2;
    public const PAYMENT_3 = 3;
    public const PAYMENT_4 = 4;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $faker = DatabaseSeeder::createFaker();

            for ($i = 1; $i<=self::TOTAL_PAYMENTS; $i++) {
                $id = $i;
                Payment::create([
                    'id' => $id,
                    'user_id' => UsersTableSeeder::USER_BUYER,
                    'receipt_id' => ReceivingTableSeeder::ITEM_1,
                    'type' => 1,
                    'status' => 1,
                    'amount' => random_int(10, 1000),
                    'echeck_email' => false,
                    'payto_fullname' => 'test',
                    'memo' => $faker->realText,
                    'notes' => $faker->realText,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]);
            }
    }
}
