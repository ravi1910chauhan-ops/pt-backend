<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Backup;

use App\Models\Backup\BackupTask;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Services\File\FileService;
use Illuminate\Support\Facades\Log;

/**
 * Class BackupService
 * @package App\Services\Payment
 */
class BackupService
{
    public const TYPE_FILE = 1;
    public const TYPE_DB = 2;
    
    public const TEMPORARY_DIRECTORY = 'storage/backup';
    public const STORAGE_DIRECTORY = 'backups/databases';
    
    /**
     * @param array $data
     * @return BackupTask
     */
    public function create(array $data = []): BackupTask
    {
        $user = auth()->user();
        $task = BackupTask::create([
            'created_by' => $user ? $user->id : null,
            'task_type' => BackupTask::TASK_BACKUP,
            'db_file_size' => 0,
            'db_file_name' => $this->getDbFileName(),
            'db_migrations' => $this->getDbMigrations(),
            'status' => BackupTask::STATUS_NEW,
        ]);
        
        return $task;
    }
    
    /**
     * @param BackupTask $model
     * @return BackupTask
     */
    public function restore(BackupTask $model): BackupTask
    {
        $user = auth()->user();
        $task = BackupTask::create([
            'created_by' => $user ? $user->id : null,
            'task_type' => BackupTask::TASK_RESTORE,
            'db_file_size' => $model->db_file_size,
            'db_file_name' => $model->db_file_name,
            'db_migrations' => $this->getDbMigrations(),
            'status' => BackupTask::STATUS_NEW,
        ]);
        
        return $task;
    }
    
    /**
     * @return int
     */
    public function getDbMigrations(): int
    {
        return (int)DB::table('migrations')
            ->orderBy('id', 'desc')->pluck('id')->first();
    }
    
    /**
     * @return bool
     */
    public function canCreateBackup(): bool
    {
        $beginOfDay = strtotime('today', time());
        $endOfDay   = strtotime('tomorrow', $beginOfDay) - 1;
        $count = DB::connection(App::runningUnitTests() ? 'sqlite' : Config('app.maintanceConnection'))
            ->table('backup_tasks')->whereBetween('created_at', [$beginOfDay, $endOfDay])
            ->where('task_type', BackupTask::TASK_BACKUP)
            ->where('db_file_name', 'like', '%manual%')
            ->count();
        return $count == 0;
    }
    
    /**
     * @return string
     */
    public function getDbFileName(): string
    {
        return 'bmi_'.Config('app.env').'-manual-'.date('Y-m-d').'-'.$this->getDbMigrations().'.sql.gz';
    }
    
    /**
     * @return void
     */
    public function checkTask(): void
    {
        $model = BackupTask::where('status', BackupTask::STATUS_NEW)->first();
        if ($model) {
            try {
                $model->status = BackupTask::STATUS_IN_PROCESS;
                $model->save();
                switch ($model->task_type) {
                    case BackupTask::TASK_RESTORE:
                        $this->runRestoreTask($model);
                        break;
                    case BackupTask::TASK_BACKUP:
                        $this->runBackupTask($model);
                        break;
                    default:
                        break;
                }
            } catch (\Exception $ex) {
                Log::debug($ex->getMessage());
                $model->status = BackupTask::STATUS_ERROR;
                $model->log = $ex->getMessage();
                $model->save();
            }
        }
    }
    
    /**
     * @param BackupTask $model
     * @return void
     */
    public function runBackupTask(BackupTask $model): void
    {
        echo 'Create backup '.$model->db_file_name.PHP_EOL;
        $dbHost = Config('database.connections.mysql.write.host');
        $dbUser = Config('database.connections.mysql.username');
        $dbPassword = Config('database.connections.mysql.password');
        $dbName = Config('database.connections.mysql.database');
        $fileName = $this->getDbFileName();
        $filePath = self::TEMPORARY_DIRECTORY.DIRECTORY_SEPARATOR.$fileName;
        $command = 'mysqldump \
        --host="'.$dbHost.'" \
        --user="'.$dbUser.'" \
        --password="'.$dbPassword.'" \
        --add-drop-table \
        --verbose \
        --force \
        --default-character-set=utf8 \
        --no-tablespaces \
        "'.$dbName.'" | gzip > "'.$filePath.'"';
        exec($command);
        if (is_writable($filePath)) {
            $model->db_file_size = filesize($filePath);
            $fileService = new FileService();
            $fileService->uploadFile($filePath, self::STORAGE_DIRECTORY . '/' . $fileName);
            unlink($filePath);
        }
        $model->status = BackupTask::STATUS_DONE;
        $model->save();
    }
    
    /**
     * @param BackupTask $model
     * @return void
     */
    public function runRestoreTask(BackupTask $model): void
    {
        echo 'Restore backup '.$model->db_file_name.PHP_EOL;
        $dbHost = Config('database.connections.mysql.write.host');
        $dbUser = Config('database.connections.mysql.username');
        $dbPassword = Config('database.connections.mysql.password');
        $dbName = Config('database.connections.mysql.database');
        $fileService = new FileService();
        $key = self::STORAGE_DIRECTORY . '/' . $model->db_file_name;
        $tempFilePath = self::TEMPORARY_DIRECTORY . '/' . $model->db_file_name;
        $fileService->readFile($tempFilePath, $key);
        if (is_writable($tempFilePath)) {
            exec('gzip --force -d '.$tempFilePath);
        }
        $sqlFile = basename($tempFilePath, '.gz');
        $uncompressedFile = self::TEMPORARY_DIRECTORY . '/' . $sqlFile;
        if (is_writable($uncompressedFile)) {
            $command = 'mysql -h'.$dbHost.' -u'.$dbUser.' -D'.$dbName.' -p'.$dbPassword.' < '.$uncompressedFile;
            exec($command);
            unlink($uncompressedFile);
        }

        $model->status = BackupTask::STATUS_DONE;
        $model->save();
    }
}
