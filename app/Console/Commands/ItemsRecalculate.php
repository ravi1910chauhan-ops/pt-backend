<?php

namespace App\Console\Commands;

use App\Models\Item\Item;
use App\Services\Item\RecalculateItemService;
use Illuminate\Console\Command;

class ItemsRecalculate extends Command
{
    /**
     * Update all models
     *
     * @var string
     */
    protected $signature = 'items:recalculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update calculated costs for items that have inventory';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $startTime = microtime(true);

        $items = Item::where('inventory', '>', 0)->get();
        $itemsCount = count($items);

        foreach ($items as $item) {
            $service = new RecalculateItemService();
            $item = $service->updateCalculatedCost($item);
            echo $item->id . '=' . $item->calculated_cost . "\n";
        }

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $this->info("Items {$itemsCount} were successfully updated\n");
        $this->info("Command executed in {$executionTime} seconds");
    }
}
