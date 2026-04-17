<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ClearTrackingNumbers extends Command
{
    protected $name = 'clear:tracking-numbers';

    protected $description = 'Delete unused tracking numbers that are not attached to receipt';

    protected $signature = 'clear:tracking-numbers';

    /**
     * @return int
     */
    public function handle(): int
    {
        // There is an issue when user adds tracking number to receipt but do not save the receipt
        // tracking numbers will steel be saved in database but is not used anywhere
        // for now we are removing such tracking numbers via cron job...
        $oneDayAgo = Carbon::now()->subDay()->timestamp;
        DB::table('tracking_numbers')
            ->where('created_from_receipt', 1)
            ->whereNull('receipt_id')
            ->where('created_at', '<', $oneDayAgo)
            ->delete();

        return self::SUCCESS;
    }
}
