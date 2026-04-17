<?php

namespace Database\Factories\Backup;

use App\Models\Synchronize\SynchronizeTask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class SynchronizeTaskFactory
 * @package Database\Factories\Backup
 */
class SynchronizeTaskFactory extends Factory
{
    
    /**
     * @var string
     */
    protected $model = SynchronizeTask::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'model_id' => random_int(1, 10),
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_ITEM,
            'status' => SynchronizeTask::STATUS_NEW,
        ];
    }
}
