<?php

namespace Database\Factories\Receipt;

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ReceiptFactory
 * @package Database\Factories\Receipt
 */
class ReceiptFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Receipt::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'delivery_method' => Receipt::DELIVERY_DROP_OFF,
            'no_tracking' => true,
            'no_buyer' => true,
            'no_items' => true,
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_RECEIVER])->id;
            }
        ];
    }
}
