<?php

namespace App\Console\Commands;

use App\Services\Warehouse\RecalculateWarehouseService;
use Illuminate\Console\Command;

class WarehousesRecalculate extends Command
{
    /**
     * @var string
     */
    protected $signature = 'warehouses:recalculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update total_cost and total_items of the warehouses';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $startTime = microtime(true);

        // update warehouse total_items and total_cost
        (new RecalculateWarehouseService())->updateTotalItemsAndTotalCost();

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        $this->info("Warehouses update command was executed in {$executionTime} seconds");
    }
}
