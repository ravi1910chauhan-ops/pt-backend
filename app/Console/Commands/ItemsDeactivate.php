<?php

namespace App\Console\Commands;

use App\Models\Item\Item;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ItemsDeactivate extends Command
{
    /**
     * Update all models
     *
     * @var string
     */
    protected $signature = 'items:deactivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate items which receive_by_date is less than now. Run command in NewYork timezone';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $startTime = microtime(true);
//        Carbon::setTestNow(Carbon::create(2024, 3, 28, 23, 59, 00, 'America/New_York')); //freeze date for test

        $itemIds = Item::where('receive_by_date', '<=', Carbon::now()->timestamp)
            ->where(['status' => Item::STATUS_ENABLED])->pluck('id')->toArray();

        // deactivate items
        Item::where('receive_by_date', '<=', Carbon::now()->timestamp)
            ->where(['status' => Item::STATUS_ENABLED])
            ->update(['status' => Item::STATUS_DISABLED]);

        // add to log
        $itemIdsText = $itemIds ? implode(',', $itemIds) : '(no items)';
        \DB::table('logs')
            ->insert([
                'object' => 'items:deactivate',
                'log' => "Items {$itemIdsText} were successfully updated\n",
                'created_at' => time()
            ]);

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        $this->info("Command executed in {$executionTime} seconds");
    }
}
