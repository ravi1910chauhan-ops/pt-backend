<?php

namespace Database\Factories\Synchronize;

use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class SynchronizeLogFactory
 * @package Database\Factories\Synchronize
 */
class SynchronizeLogFactory extends Factory
{

    /**
     * @var string
     */
    protected $model = SynchronizeLog::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'entity_id' => random_int(1, 10),
            'status' => SynchronizeTask::STATUS_IN_PROCESS,
            'entity_type' => SynchronizeLog::ENTITY_TYPE_ITEM,
            'method' => SynchronizeLog::METHOD_CREATING,
            'info' => '',
        ];
    }
}
