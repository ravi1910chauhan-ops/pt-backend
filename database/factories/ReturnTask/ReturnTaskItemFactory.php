<?php

namespace Database\Factories\ReturnTask;

use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Seeders\ReturnTaskTableSeeder;
use Database\Seeders\ItemTableSeeder;
use App\Models\ReturnTask\ReturnTaskItem;

/**
 * Class ReturnTaskItemFactory
 * @package Database\Factories\ReturnTask
 */
class ReturnTaskItemFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = ReturnTaskItem::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'return_task_id' => ReturnTaskTableSeeder::RETURN_TASK_1,
            'item_id' => ItemTableSeeder::ITEM_1,
            'quantity' => 1,
            'type' => ReturnTaskItem::TYPE_DAMAGE,
            'description' => 'test '.rand(1, 100),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
