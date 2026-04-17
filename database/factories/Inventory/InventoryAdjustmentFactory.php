<?php

namespace Database\Factories\Inventory;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class InventoryAdjustmentFactory
 * @package Database\Factories\Inventory
 */
class InventoryAdjustmentFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = InventoryAdjustment::class;

    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'item_id' => Item::factory(),
            'notes' => $this->faker->unique()->text(2048),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_MANAGER])->id;
            },
        ];
    }
}
