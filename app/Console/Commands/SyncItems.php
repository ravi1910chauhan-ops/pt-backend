<?php

namespace App\Console\Commands;

use App\Services\Sellercloud\ItemSyncService;
use Illuminate\Console\Command;

class SyncItems extends Command
{
    protected $name = 'sync:items';

    protected $description = 'Sync items in sellercloud';

    protected $signature = 'sync:items';

    /**
     * @return int
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');

        (new ItemSyncService())->sync();
        $this->info('Items sync has been finished.');
    }
}
