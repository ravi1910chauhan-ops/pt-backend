<?php

namespace App\Console\Commands;

use App\Services\Sellercloud\ReceiptSyncService;
use Illuminate\Console\Command;

class SyncReceipts extends Command
{
    protected $name = 'sync:receipts';

    protected $description = 'Sync receipts in sellercloud';

    protected $signature = 'sync:receipts';

    /**
     * @return int
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');

        // create receipts
        (new ReceiptSyncService())->sync();
        $this->info('Receipts sync has been finished.');
    }
}
