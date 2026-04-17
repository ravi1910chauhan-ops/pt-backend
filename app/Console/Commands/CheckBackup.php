<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Backup\BackupService;

class CheckBackup extends Command
{
    protected $name = 'backup:check';

    protected $description = 'Check backup tasks';

    protected $signature = 'backup:check';

    /**
     * Seconds to sleep
     */
    private const MAX_QUEUE_CHECK_TIMEOUT = 10;

    /**
     * Every N minutes drop process
     */
    private const TIME_LIMIT = 600;

    /**
     * @param int $time
     * @return bool
     */
    public function checkRuntime(int $time): bool
    {
        $difference = time() - $time;
        if ($difference > self::TIME_LIMIT) {
            return true;
        }
        return false;
    }

    /**
     * @return int
     */
    public function handle(BackupService $backup): int
    {
        $time = time();
        while (true) {
            try {
                $backup->checkTask();
            } catch (\Exception $e) {
                continue;
            }
            if ($this->checkRuntime($time)) {
                return self::FAILURE;
            }
            sleep(self::MAX_QUEUE_CHECK_TIMEOUT);
        }

        return self::SUCCESS;
    }
}
