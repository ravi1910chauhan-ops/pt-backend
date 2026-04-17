<?php

namespace App\Services\Sellercloud;

use App\Helpers\ConstantHelper;
use App\Models\Courier\Courier;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Balance\UserBalanceService;
use App\Services\Invoice\InvoiceService;
use App\Services\Item\RecalculateItemService;
use App\Services\Sellercloud\exceptions\SellercloudException;
use App\Services\TrackingMore\TrackingMore;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * @SuppressWarnings(PHPMD)
 */
class InvoiceSyncService extends SyncService
{
    public const  DEFAULT_PAGE = 1;
    public const  DEFAULT_PAGE_SIZE = 50;

    public const  STATUS_COMPLETED = 3;
    public const  SELLERCLOUD_STATUS_CANCELLED = -1;

    private const  NOTES_GENERAL = 0;
    private const  NOTES_CUSTOMER_INSTRUCTIONS = 1;
    private const  NOTES_CUSTOMER_SERVICE = 2;

    /**
     * See https://bmitest2.api.sellercloud.us/rest/swagger/ui/index#!/Orders/Orders_GetAll
     */
    public const UPDATED_RANGE_LAST_24_HOURS = 12;

    /**
     * See https://bmitest2.api.sellercloud.us/rest/swagger/ui/index#!/Orders/Orders_GetAll
     * https://w3tls.net/aq7NIGa4e01a753a3fc813db374a849f00318d.png
     */
    const SHIPPED_STATUS_FULLY_SHIPPED = 3;

    /**
     * Stores the list of invoice items that would be saved.
     * This var is needed because we need to collect child items from kits as well as a plain items
     * and include its quantity and price in case if same item is on different kits included to one order
     */
    public $invoiceItemsList = [];

    public function sync(): bool
    {
        SynchronizeTask::checkRunning(SynchronizeTask::TASK_SYNCHRONIZE_INNVOICE);
        $this->task = SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_INNVOICE,
            'status' => SynchronizeTask::STATUS_IN_PROCESS
        ]);

        $params = [
            'pageNumber' => self::DEFAULT_PAGE,
            'pageSize' => self::DEFAULT_PAGE_SIZE,
            'model.warehouseID' => implode(',', $this->getWarehouseSyncIds()),
            'model.orderStatus' => self::STATUS_COMPLETED,
            // in general model.shipFromDate would be enought but client asked to filter also be shippingStatus
            'model.shippingStatus' => self::SHIPPED_STATUS_FULLY_SHIPPED,
            'model.updatedFromDateRange' => self::UPDATED_RANGE_LAST_24_HOURS,
            'model.shipFromDate' => Config('sellercloud.invoicesShippedFromDate'),
        ];

        $response = $this->client->getOrdersRequest($params);
        if ($response->successful()) {
            $data = $response->json();
            $totalOrders = Arr::get($data, 'TotalResults');
            $totalPages = ceil($totalOrders / self::DEFAULT_PAGE_SIZE);

            for ($page = 1; $page <= $totalPages; $page++) {
                // for page 1 we already have a response. no need to send a separate api request
                if ($page != 1) {
                    $params['pageNumber'] = $page;
                    $response = $this->client->getOrdersRequest($params);
                }

                if (!$response->successful()) {
                    // add error on the task level
                    continue;
                }

                $ordersResponse = $response->json();

                $orders = Arr::get($ordersResponse, 'Items');
                foreach ($orders as $orderData) {
                    $syncId = $orderData['ID'];

                    $syncLastUpdated = Arr::get($orderData, 'LastUpdated');
                    $invoiceSynced = Invoice::where('sync_id', $syncId)->first();

                    // Check invoice was not changed since last sync
                    if (!empty($invoiceSynced) && $invoiceSynced->sync_last_updated == $syncLastUpdated) {
                        $this->task->skippedTotal++;
                        continue;
                    }

                    $this->entityLog = $this->task->prepareEntityLog($syncId, SynchronizeLog::ENTITY_TYPE_INVOICE);
                    $this->entityLog->logApiData($response, $orderData);

                    try {
                        $this->syncOrder($invoiceSynced, $orderData);

                        ($this->entityLog->hasWarning()) ? $this->task->warningTotal++ : $this->task->successTotal++;
                        $this->entityLog->saveLog();

                        Invoice::where('sync_id', $syncId)
                            ->update(['sync_status' => SyncStatus::getStatusByLog($this->entityLog)]);
                    } catch (\Throwable $e) {
                        $this->task->failedTotal++;

                        $this->entityLog->addError($e->getMessage());
                        // Assumption: we can skip stack_trace logging if error is an instance of SellercloudExceptions
                        $this->entityLog->stack_trace = substr($e->getTraceAsString(), 0, 400) . '...';
                        $this->entityLog->saveLog();

                        Invoice::where('sync_id', $syncId)->update(['sync_status' => SyncStatus::ERROR]);
                        continue;
                    }
                }
            }
        }

        // delete cancelled orders
        $this->syncCancelled();

        // mark task as done and store counters
        $this->task->endLog();
        return false;
    }


    /**
     * Get sync_ids of warehouse on sellercloud
     * @return array
     */
    private function getWarehouseSyncIds(): array
    {
        $warehouseIds = [];
        $warehouses = Warehouse::get();
        foreach ($warehouses as $warehouse) {
            // See BT-7067: do no sync orders from delaware
            if (strtoupper($warehouse->warehouse_id) == "DELAWARE 101"
                || strtoupper($warehouse->warehouse_id) == "DELAWARE") {
                continue;
            }
            if (!empty($warehouse->sync_id)) {
                $warehouseIds[] = $warehouse->sync_id;
            }
        }
        return $warehouseIds;
    }

    /**
     * If invoice is cancelled on sellercloud it should be removed from PM
     * We need to make a separate request for that because
     * @return bool
     */
    private function syncCancelled(): bool
    {
        $params = [
            'pageNumber' => self::DEFAULT_PAGE,
            'pageSize' => self::DEFAULT_PAGE_SIZE,
            'model.warehouseID' => implode(',', $this->getWarehouseSyncIds()),
            'model.orderStatus' => self::SELLERCLOUD_STATUS_CANCELLED,
            'model.updatedFromDateRange' => self::UPDATED_RANGE_LAST_24_HOURS,
        ];

        $response = $this->client->getOrdersRequest($params);
        if ($response->successful()) {
            $data = $response->json();
            $totalOrders = Arr::get($data, 'TotalResults');
            $totalPages = ceil($totalOrders / self::DEFAULT_PAGE_SIZE);

            for ($page = 1; $page <= $totalPages; $page++) {
                // for page 1 we already have a response. no need to send a separate api request
                if ($page != 1) {
                    $params['pageNumber'] = $page;
                    $response = $this->client->getOrdersRequest($params);
                }

                if (!$response->successful()) {
                    // add error on the task level
                    continue;
                }

                $ordersResponse = $response->json();

                $orders = Arr::get($ordersResponse, 'Items');
                foreach ($orders as $orderData) {
                    $syncId = $orderData['ID'];
                    $invoiceSynced = Invoice::where('sync_id', $syncId)->first();

                    // if invoice already deleted from PM database just skip this iteration and entity logging
                    if (!$invoiceSynced) {
                        $this->task->skippedTotal++;
                        continue;
                    }

                    // double check that  order status is cancelled because we will delete such order
                    if ($orderData['StatusCode'] == self::SELLERCLOUD_STATUS_CANCELLED) {
                        $this->entityLog = $this->task->prepareEntityLog(
                            $invoiceSynced->sync_id,
                            SynchronizeLog::ENTITY_TYPE_INVOICE,
                            SynchronizeLog::METHOD_DELETING
                        );

                        try {
                            $invoiceService = new InvoiceService();
                            // TODO: check that invoice_items are items deleted inside the service (in observer branch)
                            $invoiceService->delete($invoiceSynced);

                            $this->task->deletedTotal++;
                            $this->entityLog->saveLog();
                        } catch (\Throwable $e) {
                            $this->task->failedTotal++;

                            $this->entityLog->addError($e->getMessage());
                            $this->entityLog->stack_trace = $e->getTraceAsString();
                            $this->entityLog->saveLog();
                        }
                    }
                }
            }
        }
        return false;
    }

    private function syncOrder($invoiceSynced, array $orderResponse)
    {
        $syncId = Arr::get($orderResponse, 'ID');

        try {
            DB::beginTransaction();

            $notes = $this->getOrderNotes($syncId);

            $invoice = $invoiceSynced ? $invoiceSynced : new Invoice;
            $invoice->warehouse_id = $this->getWarehouseId($orderResponse);
            $invoice->buyer_id = Config('sellercloud.defaultBuyerId');
            $invoice->created_by = Config('sellercloud.defaultCreatedByUserId');
            $invoice->status = Invoice::STATUS_COMPLETE;

            $invoice->created_at = $this->convertSellercloudDate(Arr::get($orderResponse, 'CreatedOn'));
            $invoice->updated_at = Arr::get($orderResponse, 'LastUpdated');

            $dueDate = Arr::get($orderResponse, 'OrderShippingPromiseDate', null);
            $invoice->due_date = $dueDate ? $this->convertSellercloudDate($dueDate) : null;

            $invoice->sync_id = $syncId;
            $invoice->sync_last_updated = Arr::get($orderResponse, 'LastUpdated');
            $invoice->notes = !empty($notes) ? $notes : $invoice->notes;

            if ($invoice->save()) {
                $this->syncItems($invoice, $orderResponse);
                $this->syncTrackingNumbers($invoice, $orderResponse);
                $this->syncSerials($invoice);
            }

            // TODO:checkout
            (new UserBalanceService())->recalculateBalance($invoice->buyer);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * @param int $id
     * @return string
     */
    private function getOrderNotes(int $id): string
    {
        $result = '';
        $notes = [];

        $response = $this->client->getOrderNotesRequest(['id' => $id]);
        $this->entityLog->logApiData($response);

        if (!$response->successful()) {
            $this->entityLog->addWarning("Unable to get order notes. SC response: {$response->body()}");
            return $result;
        }

        $data = $response->json();
        foreach ($data as $note) {
            $category = Arr::get($note, 'Category');
            $note = trim(Arr::get($note, 'Note') ? Arr::get($note, 'Note') : '');
            if (!empty($note)) {
                if ($category == self::NOTES_GENERAL) {
                    $notes[self::NOTES_GENERAL][] = $note;
                }
                if ($category == self::NOTES_CUSTOMER_INSTRUCTIONS) {
                    $notes[self::NOTES_CUSTOMER_INSTRUCTIONS][] = $note;
                }
                if ($category == self::NOTES_CUSTOMER_SERVICE) {
                    $notes[self::NOTES_CUSTOMER_SERVICE][] = $note;
                }
            }
        }
        $eol = ';' . PHP_EOL;
        $result = isset($notes[self::NOTES_GENERAL]) ? 'General: ' .
            implode('; ', $notes[self::NOTES_GENERAL]) . $eol : '';
        $result .= isset($notes[self::NOTES_CUSTOMER_INSTRUCTIONS]) ?
            'Customer instructions: ' . implode('; ', $notes[self::NOTES_CUSTOMER_INSTRUCTIONS]) . $eol : '';
        $result .= isset($notes[self::NOTES_CUSTOMER_SERVICE]) ?
            'Customer service: ' . implode('; ', $notes[self::NOTES_CUSTOMER_SERVICE]) . $eol : '';
        $result = mb_substr($result, 0, ConstantHelper::MAX_LENGTH_2048);

        return $result;
    }

    /**
     * TODO: refactor it. For now just used the code from previous devs
     */
    public function convertSellercloudDate($date): int
    {
        $date = strtotime($date);
        $timezone = new \DateTimeZone(Config('sellercloud.defaultTz'));

        $dt = new \DateTime(date('Y-m-d H:i:s', $date));
        $dt->setTimeZone($timezone);
        return strtotime($dt->format('Y-m-d H:i:s'));
    }

    /**
     * TODO: because we are filtering invoices on sellercloud by synced warehouses
     * I think this function is redundand and later can be replaced
     * by getting warehouse id from a regular mapper array warehouse id=>sync_id without a db query
     */
    private function getWarehouseId($orderResponse)
    {
        $responseItems = $orderResponse['Items'];

        if (isset($responseItems[0])) {
            $warehouseSyncId = Arr::get($responseItems[0], 'ShipFromWareHouseID');
        }
        if (!empty($warehouseSyncId)) {
            $warehouse = Warehouse::where('sync_id', $warehouseSyncId)->first();
        } else {
            $warehouse = Warehouse::where('warehouse_id', Config('sellercloud.defaultWarehouseId'))->first();
        }

        if (!$warehouse || empty($warehouse->sync_id)) {
            throw new SellercloudException("Warehouse {$warehouseSyncId} is not synced");
        }
        return $warehouse->id;
    }

    /**
     * Note: it looks like that if several tracking numbers
     * are added to the invoice only one of them will be added in pointsmaker.
     * Discussed that bug with the client and they answered that there is no need to fix that
     */
    public function syncTrackingNumbers(Invoice $invoice, array $orderResponse)
    {
        $responseTrackingNumber = Arr::get($orderResponse, 'TrackingNumber');
        $existingTrackingNumber = InvoiceTrackingNumber::where('tracking_number', $responseTrackingNumber)->first();

        // if tracking number is the same as before do nothing and return from the function
        if (!empty($existingTrackingNumber)) {
            if ($invoice->id != $existingTrackingNumber->invoice_id) {
                $this->entityLog->addWarning(
                    "Tracking number {$responseTrackingNumber} exists in " .
                    "another invoice with ID {$existingTrackingNumber->invoice_id}. Adding tracking number was skipped."
                );
            }
            return;
        }

        // delete previously stored tracking number
        InvoiceTrackingNumber::where('invoice_id', $invoice->id)->delete();

        // create new invoice_tracking number
        if (!empty($responseTrackingNumber)) {
            $courierIds = [];
            try {
                $trackingMore = new TrackingMore(config('tracking'));
                $detectTracking =
                    $trackingMore->getTrackingNumbersData([$responseTrackingNumber]);
                if (!empty($detectTracking) && isset($detectTracking[0]['data'])) {
                    $courierNames = [];
                    foreach ($detectTracking[0]['data'] as $courier) {
                        $courierNames[] = $courier['courier_code'];
                    }
                    if (!empty($courierNames)) {
                        $courierIds = Courier::query()->whereIn('name', $courierNames)
                            ->get()->pluck('id')->toArray();
                    }
                }
            } catch (\Throwable $e) {
                $this->entityLog->addWarning("Unable to get info from tracking more: {$e->getMessage()}");
            }

            $trackingNumber = new InvoiceTrackingNumber;
            $trackingNumber->tracking_number = $responseTrackingNumber;
            $trackingNumber->created_by = Config('sellercloud.defaultCreatedByUserId');
            $trackingNumber->courier_id = !empty($courierIds) ? $courierIds[0] : null;
            $trackingNumber->potential_couriers =
                !empty($courierIds) ? $courierIds : null;
            $trackingNumber->invoice_id = $invoice->id;
            $trackingNumber->save();
        }
    }

    private function syncItems(Invoice $invoice, array $orderResponse)
    {
        $this->invoiceItemsList = [];
        $responseItems = Arr::get($orderResponse, 'Items');

        if (empty($responseItems)) {
            throw new SellercloudException('No items in order response');
        }

        foreach ($responseItems as $responseItem) {
            $responseItemSku = Arr::get($responseItem, 'ProductID');
            $itemModel = Item::where('sync_id', $responseItemSku)
                ->orWhere('sku', $responseItemSku)
                ->first();

            // if at least one item is not found in PM,
            // try too check maybe this product is a kit(on Sellercloud) and has child products.
            if (!$itemModel) {
                $this->checkKitProducts($responseItem);
            } else {
                $adjustedSitePrice = (float)Arr::get($responseItem, 'AdjustedSitePrice');
                $price = $adjustedSitePrice > 0 ? $adjustedSitePrice : Arr::get($responseItem, 'SitePrice');
                $this->addToInvoiceItemList($itemModel, Arr::get($responseItem, 'Qty'), $price);
            }
        }
        // stop sync of this invoice if no synced items found
        if (empty($this->invoiceItemsList)) {
            throw new SellercloudException('No synced items found.');
        }

        // delete previously saved invoice_items
        $items = $invoice->items;
        if ($items->isNotEmpty()) {
            foreach ($items as $item) {
                $item->delete();

                //TODO: recalculate item total_cost and total_quantity
                (new RecalculateItemService())->updateCalculatedFields($item->item);
            }
        }

        // saving invoice_items
        foreach ($this->invoiceItemsList as $item) {
            $invoiceItem = new InvoiceItem;
            $invoiceItem->invoice_id = $invoice->id;
            $invoiceItem->item_id = $item['itemId'];
            $invoiceItem->quantity = $item['quantity'];
            $invoiceItem->price = $item['price'];
            $invoiceItem->created_at = strtotime(Arr::get($orderResponse, 'CreatedOn'));
            $invoiceItem->updated_at = strtotime(Arr::get($orderResponse, 'LastUpdated'));
            $invoiceItem->save();

            // TODO: recalculate item total_cost and quantity
            (new RecalculateItemService())->updateCalculatedFields($invoiceItem->item);
        }

        // update invoice counters
        if (!empty($invoice->id)) {
            // refresh needed before recalculation.Otherwise relations (items, tracking number, etc)
            // that is used for calculation can hold an outdated data
            $invoice->refresh();
            $invoice->items_count = $invoice->getItemsCount();
            $invoice->items_quantity = $invoice->getItemsQuantity();
            $invoice->total_cost = $invoice->getTotalPrice();
            $invoice->save();
        }
    }

    private function syncSerials(Invoice $invoice)
    {
        $response = $this->client->getOrdersSerialsRequest(['id' => $invoice->sync_id]);
        $this->entityLog->logApiData($response);
        if (!$response->successful()) {
            $this->entityLog->addWarning("Unable to get serial numbers. SC response {$response->body()}");
            return;
        }

        $responseSerials = $response->json();

        // Delete all serial histories that were attached to current invoice
        SerialHistory::where('invoice_id', $invoice->id)->delete();

        if (!empty($responseSerials)) {
            foreach ($responseSerials as $responseSerial) {
                $item = Item::where('sync_id', $responseSerial['ProductID'])->first();

                if (!$item) {
                    $this->entityLog->addWarning(
                        "Attaching serials has failed. Unable to find item {$responseSerial['ProductID']}"
                    );
                    continue;
                }

                $serial = Serial::where('serial', $responseSerial['SerialNumber'])->first();
                if (!empty($serial) && $serial->item_id != $item->id) {
                    $this->entityLog
                        ->addWarning("Item of the serial is not the same: {$serial->item->sku} != {$item->sku}");
                    continue;
                }

                try {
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
                } catch (\Throwable $e) {
                    $this->entityLog->addWarning(
                        "Serial number {$responseSerial['SerialNumber']} was not saved {$e->getMessage()}"
                    );
                }
            }
        }
    }


    /**
     * try too check maybe this product is a kit(on Sellercloud) and has child products.
     * Since pointmaker does not have kits - client wants us to add each child product
     *  from the kit as a separate invoice item
     *
     * See: https://teamjiragbk.atlassian.net/browse/BT-6947
     */
    private function checkKitProducts($parentItemData)
    {
        $childData = [];
        $response = $this->client->getProductsRequest(['SKU' => $parentItemData['ProductID']]);
        $this->entityLog->logApiData($response);
        if (!$response->successful()) {
            throw new SellercloudException("Was not able to get product details. SC response: {$response->body()}");
        }
        $data = $response->json();
        $responseItems = Arr::get($data, 'Items');

        $responseChildProducts = (isset($responseItems[0])) ? Arr::get($responseItems[0], 'ChildProducts', []) : [];

        $i = 0;

        if (empty($responseChildProducts)) {
            throw new SellercloudException("Item with SKU {$parentItemData['ProductID']} was not found on PM");
        }

        foreach ($responseChildProducts as $responseChildProduct) {
            $childProductId = Arr::get($responseChildProduct, 'ChildProductId');
            $perKitQuantity = Arr::get($responseChildProduct, 'PerKitQty');

            $item = Item::where('sync_id', $childProductId)
                ->orWhere('sku', $childProductId) // TODO: do we need to search by sku
                ->first();

            if (!$item) {
                throw new SellercloudException("Unable to find child item from the kit with SKU {$childProductId}");
            }

            $adjustedSitePrice = (float)Arr::get($parentItemData, 'AdjustedSitePrice');
            $sitePrice = (float)Arr::get($parentItemData, 'SitePrice');
            $kitPrice = $adjustedSitePrice > 0 ? $adjustedSitePrice : $sitePrice;
            $kitPrice = $kitPrice / $perKitQuantity;
            $kitPrice = round($kitPrice, 2);

            // price of the kit is stored as a price of the first child item
            // if perKitQuantity is more than 1 then kit price of this item is divided by perKitQuantity
            $childPrice = ($i == 0) ? $kitPrice : 0;
            $quantity = Arr::get($parentItemData, 'Qty') * $perKitQuantity;

            $this->addToInvoiceItemList($item, $quantity, $childPrice);

            $i++;
        }
        return $childData;
    }

    public function addToInvoiceItemList(Item $item, $quantity, $price)
    {
        if (array_key_exists($item->id, $this->invoiceItemsList)) {
            $this->entityLog->addWarning(
                "Order contains same SKU {$item->sku} in different products (kit/non-kit or from two kits)." .
                "Please check the price and quantity."
            );
            $this->invoiceItemsList[$item->id]['quantity'] = $this->invoiceItemsList[$item->id]['quantity'] + $quantity;
        } else {
            $this->invoiceItemsList[$item->id] = ['itemId' => $item->id, 'quantity' => $quantity, 'price' => $price];
        }
    }
}
