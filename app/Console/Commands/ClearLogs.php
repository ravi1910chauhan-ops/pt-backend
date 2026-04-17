<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ClearLogs extends Command
{
    protected $name = 'clear:logs';

    protected $description = 'Delete logs after period';

    protected $signature = 'clear:logs';

    /**
     * @return int
     */
    public function handle(): int
    {
        $days = 180;
        DB::table('log_actions')
            ->where('created_at', '<', Carbon::now()->subDays($days))
            ->delete();

        return self::SUCCESS;
    }
}
