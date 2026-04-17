<?php

namespace App\Console\Commands;

use App\Services\Sellercloud\WarehouseSyncService;
use Illuminate\Console\Command;

class SyncWarehouses extends Command
{
    protected $name = 'sync:warehouses';

    protected $description = 'Sync warehouses in sellercloud';

    protected $signature = 'sync:warehouses';

    /**
     * @return int
     */
    public function handle(): void
    {
        (new WarehouseSyncService())->sync();
        $this->info('Warehouses sync has been finished.');
    }
}
