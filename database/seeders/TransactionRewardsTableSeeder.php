<?php
namespace Database\Seeders;

use App\Helpers\ConstantHelper;
use App\Models\Transaction\TransactionRewards;
use Illuminate\Database\Seeder;

class TransactionRewardsTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            TransactionRewards::create([
                'id' => ReceivingTableSeeder::ITEM_1,
                'user_id' => UsersTableSeeder::USER_BUYER,
                'receipt_id' => ReceivingTableSeeder::ITEM_1,
                'amount' => ConstantHelper::BUYER_REWARD,
                'created_at' => time(),
                'updated_at' => time(),
            ]);
    }
}
