<?php

namespace App\Console\Commands;

use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Services\Sellercloud\SellecloudClient;
use Illuminate\Console\Command;

class UpdaterSerials extends Command
{
    protected $name = 'updater:serials';

    protected $description = 'Temporary console command that is needed to update invoice serial numbers from SC';

    protected $signature = 'updater:serials';

    private SellecloudClient $client;

    /**
     * @return int
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');
        $startTime = microtime(true);

        $this->client = new SellecloudClient(config('sellercloud'));

        $invoices = Invoice::whereNotNull('sync_id')
            ->orderBy('id', 'desc')->limit(100)->get();

        foreach ($invoices as $invoice) {
            $this->info("Invoice: {$invoice->id}; Sellercloud id: {$invoice->sync_id}");
            $this->saveSerials($invoice);
            $this->info('***********');
        }

        $executionTime = microtime(true) - $startTime;
        $this->info("Command executed in {$executionTime} seconds");
    }

    public function saveSerials($invoice)
    {
        $response = $this->client->getOrdersSerialsRequest(['id' => $invoice->sync_id]);
        if (!$response->successful()) {
            $this->warn("Unable to get serial numbers: {$response->body()}");
            return;
        }
        $responseSerials = $response->json();

        // Check with BA - do we need to delete all the items
        SerialHistory::where('invoice_id', $invoice->id)->delete();

        if (empty($responseSerials)) {
            $this->info("No serials");
            return;
        }
        foreach ($responseSerials as $responseSerial) {
            $this->info(" - Serial: {$responseSerial['SerialNumber']}; Item: {$responseSerial['ProductID']}");

            $item = Item::where('sync_id', $responseSerial['ProductID'])->first();

            if (!$item) {
                $this->warn("Unable to find item {$item->id}");
                continue;
            }

            $serial = Serial::where('serial', $responseSerial['SerialNumber'])->first();
            if (!empty($serial) && $serial->item_id != $item->id) {
                $this->warn("Item id of the serial is not the same: {$serial->item_id} != {$item->id}");
                continue;
            }

            if (empty($serial)) {
                $serial = new Serial();
            }
            $serial->serial = $responseSerial['SerialNumber'];
            $serial->item_id = $item->id;
            $serial->is_used = true;
            $serial->save();

            $serialHistory = new SerialHistory();
            $serialHistory->invoice_id = $invoice->id;
            $serialHistory->serial_id = $serial->id;
            $serialHistory->save();
        }
    }
}
