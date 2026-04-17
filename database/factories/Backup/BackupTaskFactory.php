<?php

namespace Database\Factories\Backup;

use App\Models\Backup\BackupTask;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * Class BackupTaskFactory
 * @package Database\Factories\Backup
 */
class BackupTaskFactory extends Factory
{
    
    /**
     * @var string
     */
    protected $model = BackupTask::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
            'task_type' => BackupTask::TASK_BACKUP,
            'db_migrations' => 0,
            'db_file_size' => 0,
            'status' => BackupTask::STATUS_NEW,
        ];
    }
}
