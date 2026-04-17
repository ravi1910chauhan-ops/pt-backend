<?php

namespace Database\Factories\Serial;

use App\Models\Serial\SerialHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class SerialFactory
 * @package Database\Factories\Serial
 */
class SerialHistoryFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = SerialHistory::class;

    public function definition(): array
    {
        return [
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
