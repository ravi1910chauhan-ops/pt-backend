<?php

namespace Database\Factories\Serial;

use App\Helpers\RandomHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class SerialFactory
 * @package Database\Factories\Serial
 */
class SerialFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Serial::class;

    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'serial' => RandomHelper::generateSerial(),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_MANAGER])->id;
            },
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }

    public function withHistory($serialHistoryAttributes): Factory
    {
        return $this->afterCreating(
            function (Serial $serial) use ($serialHistoryAttributes) {
                $serialHistoryAttributes['serial_id'] = $serial->id;

                SerialHistory::factory()->create($serialHistoryAttributes);
            }
        );
    }
}
