<?php
namespace Database\Seeders;

use App\Models\Backup\BackupTask;
use Illuminate\Database\Seeder;

class BackupTaskTableSeeder extends Seeder
{
    public const BACKUP_1 = 1;
    public const BACKUP_2 = 2;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            BackupTask::create([
                'id' => self::BACKUP_1,
                'created_by' => UsersTableSeeder::DEFAULT_ADMIN,
                'db_file_size' => 0,
                'db_file_name' => 'test.gz',
                'db_migrations' => 10,
                'status' => BackupTask::STATUS_NEW,
                'task_type' => BackupTask::TASK_BACKUP,
                'created_at' => time(),
                'updated_at' => time(),
            ]);
    }
}
