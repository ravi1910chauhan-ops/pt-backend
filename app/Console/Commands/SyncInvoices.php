<?php

namespace App\Console\Commands;

use App\Services\Sellercloud\InvoiceSyncService;
use Illuminate\Console\Command;

class SyncInvoices extends Command
{
    protected $name = 'sync:invoices';

    protected $description = 'Sync invoices in sellercloud';

    protected $signature = 'sync:invoices';

    /**
     * @return int
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');

        // create invoices and delete invoices
        (new InvoiceSyncService())->sync();
        $this->info('Invoices sync has been finished.');
    }
}
