<?php

namespace App\Console\Commands;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use DB;
use Illuminate\Console\Command;

class ArchiveCsv extends Command
{
    protected $name = 'archive:csv';

    protected $description = 'Imports csv file for the warehouse with item inventories';

    protected $signature = 'archive:csv {warehouse}';
    private $startTime;

    /**
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');
        $this->startTime = microtime(true);

        $warehouseId = $this->argument('warehouse');

        $warehouseFiles = [
            '1' => storage_path('csv/inventory-swath.csv'),
            '2' => storage_path('csv/inventory-delaware.csv')
        ];

        $this->uploadInventoryFromCsv($warehouseId, $warehouseFiles[$warehouseId]);

        $endTime = microtime(true);
        $executionTime = $endTime - $this->startTime;
        $this->info("Command executed in {$executionTime} seconds");
    }

    private function uploadInventoryFromCsv($warehouseId, $filePath)
    {
        $buyer = User::where('uid', '666')->first();
        $admin = User::where('uid', '23052')->first();

        $totalCost = 0;
        $totalQuantity = 0;

        $itemIds = [];

        $csvData = [];
        $handle = fopen($filePath, "r");
        if ($handle !== false) {
            while (($data = fgetcsv($handle)) !== false) {
                $csvData[] = $data;
            }
            fclose($handle);

            DB::beginTransaction();
            try {
                $receipt = new Receipt();
                $receipt->receipt_type = Receipt::RECEIPT_TYPE_RECEIVING;
                $receipt->delivery_method = Receipt::DELIVERY_SHIP_DIRECT;
                $receipt->warehouse_id = $warehouseId;
                $receipt->no_tracking = true;
                $receipt->no_items = false;
                $receipt->no_buyer = false;
                $receipt->buyer_id = $buyer->id;
                $receipt->notes = '';
                $receipt->void = false;
                $receipt->active = false;
                $receipt->manual_status = true;
                $receipt->status = Receipt::STATUS_VERIFIED;
                $receipt->created_by = $admin->id;
                $receipt->wpo = false;
                $receipt->save();

                foreach ($csvData as $csvDatum) {
                    $sku = trim($csvDatum[0]);
                    $receivedQty = intval($csvDatum[3]);
                    $cost = floatval(str_replace(',', '.', $csvDatum[4]));

                    $item = Item::where('sku', $sku)->first();
                    if (!$item) {
                        $this->warn("Item {$sku} does not exist.");
                        continue;
                    }

                    if (!$sku) {
                        $this->warn("Sku is empty does not exist.");
                        continue;
                    }

                    if ($receivedQty <= 0) {
                        $this->warn("Item {$sku} received quantity {$receivedQty} is not positive");
                        continue;
                    }

                    // skip if item is mentioned in the file more than once
                    if (in_array($item->id, $itemIds)) {
                        $this->warn("Item {$sku} duplicated in a file. Skipping it.");
                        continue;
                    } else {
                        $itemIds[] = $item->id;
                    }

                    $totalQuantity = $totalQuantity + $receivedQty;
                    $totalCost = $totalCost + $cost * $receivedQty;

                    $receiptItem = new ReceiptItem();
                    $receiptItem->item_id = $item['id'];
                    $receiptItem->receipt_id = $receipt->id;
                    $receiptItem->cost = $cost;
                    $receiptItem->expected_qty = 0;
                    $receiptItem->received_qty = $receivedQty;
                    $receiptItem->commission = 0.00;
                    $receiptItem->created_at = time();
                    $receiptItem->updated_at = time();
                    $receiptItem->save();
                }
                $this->info("Receipt created successfully. Quantity {$totalQuantity}.Total cost: {$totalCost}.");
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                $this->warn("UNABLE to save receipt for warehouse {$warehouseId} {$e->getMessage()}");
            }
        }
    }
}
