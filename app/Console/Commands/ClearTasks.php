<?php

namespace App\Console\Commands;

use App\Models\Synchronize\SynchronizeLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearTasks extends Command
{
    protected $name = 'clear:tasks';

    protected $description = 'Delete succeed tasks and clear api_data logs';

    protected $signature = 'clear:tasks';

    /**
     * @return int
     */
    public function handle(): int
    {
        DB::table('synchronize_tasks')
            ->where('created_at', '<', strtotime('-90 day', time()))
            ->delete();

        DB::table('synchronize_logs')
            ->where('created_at', '<', strtotime('-7 day', time()))
            ->where('status', SynchronizeLog::STATUS_SUCCESS)
            ->update(['api_data' => null]);

        DB::table('synchronize_logs')
            ->where('created_at', '<', strtotime('-14 days', time()))
            ->whereIn('status', [SynchronizeLog::STATUS_ERROR, SynchronizeLog::STATUS_WARNING])
            ->update(['api_data' => null, 'stack_trace' => null]);

        return self::SUCCESS;
    }
}
