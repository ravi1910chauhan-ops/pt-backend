<?php

namespace Database\Factories\ReturnTask;

use App\Helpers\RandomHelper;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ReturnTaskItemSerialFactory
 * @package Database\Factories\ReturnTask
 */
class ReturnTaskItemSerialFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = ReturnTaskItemSerial::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'serial' => RandomHelper::generateSerial(),
            'created_at' => time(),
            'updated_at' => time(),
        ];
    }
}
