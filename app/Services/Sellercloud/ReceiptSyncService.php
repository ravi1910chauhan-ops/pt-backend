<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace App\Services\Sellercloud;

use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Services\Sellercloud\exceptions\SellercloudException;
use Illuminate\Support\Arr;

/**
 * @SuppressWarnings(PHPMD)
 */
class ReceiptSyncService extends SyncService
{
    private Receipt $receipt;

    /**
     * @return void
     */
    public function sync(): void
    {
        SynchronizeTask::checkRunning(SynchronizeTask::TASK_SYNCHRONIZE_RECEIPTS);
        $this->task = SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_RECEIPTS,
            'status' => SynchronizeTask::STATUS_IN_PROCESS
        ]);

        $createdFromTimestamp = strtotime(Config('sellercloud.receiptsCreatedFromDate'));
        $models = Receipt::where('sync_status', SyncStatus::SYNC_REQUIRED)
            ->where('created_at', '>=', $createdFromTimestamp)
            ->orderBy('updated_at', 'desc')->get();

        foreach ($models as $model) {
            $this->entityLog = $this->task->prepareEntityLog($model->id, SynchronizeLog::ENTITY_TYPE_RECEIPT);

            try {
                $this->syncPurchaseOrder($model);

                ($this->entityLog->hasWarning()) ? $this->task->warningTotal++ : $this->task->successTotal++;
                $this->entityLog->saveLog();

                // because of observers: can be removed after observers refactoring
                $model->updateQuietly(['sync_status' => SyncStatus::getStatusByLog($this->entityLog)]);
            } catch (\Throwable $e) {
                $this->task->failedTotal++;

                $this->entityLog->addError($e->getMessage());
                // Assumption: we can skip stack_trace logging if error is an instance of SellercloudExceptions
                $this->entityLog->stack_trace = substr($e->getTraceAsString(), 0, 400) . '...';
                $this->entityLog->saveLog();

                // because of observers: can be removed after observers refactoring
                $model->updateQuietly(['sync_status' => SyncStatus::ERROR]);

                continue;
            }
        }

        // mark task as done and store counters
        $this->task->endLog();
    }

    /**
     * Sync receipt from PM to SC
     * @return bool
     */
    public function syncPurchaseOrder(Receipt $model): bool
    {
        $this->receipt = $model;
        $this->receipt->setRelation(
            'items',
            $this->receipt->items()->with('item')->orderBy('id', 'asc')->get()
        );

        if ($this->receipt->items->isEmpty()) {
            throw new SellercloudException("Receipt items are empty.");
        }

        // check all items from receipt are synced. Otherwise halt the execution.
        if ($this->hasNonSyncedItem()) {
            throw new SellercloudException("Receipt has non-synced items. Please wait until items will be synced");
        }

        // check if all items from receipt have zero quantity and if so - halt an execution
        if ($this->allItemsHaveZeroQuantity()) {
            throw new SellercloudException("Unable to create PO. All receipt items have a 0 received quantity.");
        }

        // check PO exists on sellercloud
        $alreadyExists = !empty($this->receipt->sync_id) ? true : false;
        if (!empty($this->receipt->sync_id)) {
            $purchaseOrderResponse = $this->client->getPurchaseOrderRequest((string)$this->receipt->sync_id);
            if (!$purchaseOrderResponse->successful()) {
                $alreadyExists = false;
            }
        }

        if (!$alreadyExists) {
            $this->createPurchaseOrder();
        }

        // if updating existing receipt we need to separately add or update items in it
        if ($alreadyExists) {
            $this->syncItems($purchaseOrderResponse);
        }

        // add receiving sessions
        $this->syncReceivingSession();

        // add serial numbers
        $this->syncSerialNumbers();

        return true;
    }

    /**
     * Creates new PO on sellercloud.
     */
    private function createPurchaseOrder()
    {
        $items = $this->receipt->items()->with('item')->get();
        if ($items->isEmpty() || !$this->receipt->warehouse || !$this->receipt->buyer) {
            throw new SellercloudException(
                'Not enough data to create PO. Maybe items, warehouse or buyer are missing'
            );
        }

        $body = [];
        $body['CompanyID'] = $this->client->companyId;
        $body['VendorID'] = $this->client->vendorId;
        $body['POType'] = 'PurchaseOrder';
        $body['DefaultWarehouseID'] = $this->receipt->warehouse->sync_id;
        $body['CaseQtyMode'] = false;
        $body['Description'] = 'Receipt ' . $this->receipt->id . ', Buyer ' . $this->receipt->buyer->uid;
        $body['ShippingAddress'] = [
            'FirstName' => $this->receipt->warehouse->warehouse_id,
            'ZipCode' => $this->receipt->warehouse->zip,
            'City' => $this->receipt->warehouse->city,
            'Country' => $this->client::DEFAULT_COUNTRY,
            'AddressLine1' => $this->receipt->warehouse->address,
            'AddressLine2' => $this->receipt->warehouse->address2,
            'State' => $this->receipt->warehouse->state,
            'Phone' => $this->client::DEFAULT_PHONE_NUMBER,
        ];

        // assumed that all items are synced. and checkAllItemsAreSynced was executed previously in the script
        foreach ($items as $item) {
            if ($item->received_qty > 0) {
                $body['Products'][] = [
                    'ProductID' => $item->item->sync_id,
                    'QtyUnitsOrdered' => $item->received_qty,
                    'UnitPrice' => (double)$item->cost + (double)$item->commission,
                ];
            }
        }

        $response = $this->client->createPurchaseOrderRequest($body);
        $this->entityLog->logApiData($response);

        if (!$response->successful()) {
            throw new SellercloudException("Unable to create receipt. SC response: {$response->body()}");
        }

        $this->receipt->sync_id = Arr::get($response->json(), 'Id');
        // updateQuietly because of observers: can be removed after observers refactoring
        if (!$this->receipt->updateQuietly()) {
            throw new SellercloudException('Receipt was not saved');
        };
    }

    private function syncItems($purchaseOrderResponse)
    {
        // if PO is already stored on sellercloud use its response to get info about stored items
        $response = $purchaseOrderResponse;

        $itemsData = Arr::get($response->json(), 'Items', []);
        $bodyUpdate = $bodyCreate = $itemsValues = [];

        // map productId on Sellercloud to prurchaseorderItemId on sellercloud
        if (is_countable($itemsData)) {
            foreach ($itemsData as $itemData) {
                $itemsValues[$itemData['ProductID']] = $itemData;
            }
        }
        // assumed that all items are synced. and checkAllItemsAreSynced was executed previously in the script
        $items = $this->receipt->items()->with('item')->get();
        foreach ($items as $item) {
            /** @var ReceiptItem $item */
            if ($item->received_qty > 0) {
                if (isset($itemsValues[$item->item->sync_id])) {
                    // if we changing the received_qty to less than it was before -
                    // then this receipt item should not be sent.
                    // TODO: potentially we can write the warning about such situation here
                    if ($item->received_qty >= $itemsValues[$item->item->sync_id]['QtyOrdered']) {
                        $bodyUpdate[] = [
                            'ID' => $itemsValues[$item->item->sync_id]['ID'],  // PO item id (not a product id)
                            'QtyUnitsOrdered' => $item->received_qty,
                            'UnitPrice' => (double)$item->cost + (double)$item->commission,
                        ];
                    }
                } else {
                    $bodyCreate[] = [
                        'ProductID' => $item->item->sync_id,
                        'QtyUnitsOrdered' => $item->received_qty,
                        'UnitPrice' => (double)$item->cost + (double)$item->commission,
                    ];
                }
            }
        }
        //add items in purchase order
        if (!empty($bodyCreate)) {
            $response = $this->client->createPurchaseOrderItemsRequest(
                (string)$this->receipt->sync_id,
                $bodyCreate
            );
            $this->entityLog->logApiData($response);

            if (!$response->successful()) {
                $this->entityLog->addWarning("New items were not added to PO. SC response: {$response->body()}");
            }
        }
        //update items in purchase order
        if (!empty($bodyUpdate)) {
            $response = $this->client->updatePurchaseOrderItemsRequest(
                (string)$this->receipt->sync_id,
                ['Items' => $bodyUpdate],
            );
            $this->entityLog->logApiData($response);

            if (!$response->successful()) {
                $this->entityLog->addWarning(
                    "Receipt items were not updated on PO. SC response:{$response->body()}"
                );
            }
        }
    }

    /**
     * Checks that all receipt items are synced with the sellercloud.
     * Otherwise throw an error and hal the syncronisation of this particular receipt
     */
    private function hasNonSyncedItem(): bool
    {
        $items = $this->receipt->items;

        foreach ($items as $item) {
            // if at least one item is not synced - halt the syncronisation of this receipt
            if (!$item->item->sync_id) {
                return true;
            }
        }
        return false;
    }

    /**
     * check if all items from receipt have zero quantity and if so - halt an execution
     */
    private function allItemsHaveZeroQuantity(): bool
    {
        /** @var ReceiptItem $items */
        $items = $this->receipt->items;
        foreach ($items as $item) {
            if ($item->received_qty > 0) {
                return false;
            }
        }
        return true;
    }

    private function syncReceivingSession()
    {
        $response = $this->client->getPurchaseOrderRequest((string)$this->receipt->sync_id);
        $this->entityLog->logApiData($response);
        if (!$response->successful()) {
            $this->entityLog->addWarning("Unable to get info about stored PO items");
            return;
        }
        $purchaseOrderItems = Arr::get($response->json(), 'Items', []);

        $bodyParams = ['ReceiveInvoiceNumber' => 'Receipt ' . $this->receipt->id, 'Items' => []];
        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            // check that this item was not received yet
            if ($purchaseOrderItem['QtyReceived'] < $purchaseOrderItem['QtyOrdered']) {
                $data = [
                    'ID' => $purchaseOrderItem['ID'],  // PurchaseOrderItemId (not ProductId)
                    'QtyToReceive' => $purchaseOrderItem['QtyOrdered'] - $purchaseOrderItem['QtyReceived'],
                    'WarehouseId' => $this->receipt->warehouse->sync_id,
                ];

                // for Seaford warehouse we need to send BinId for receivings
                // See: https://teamjiragbk.atlassian.net/browse/BT-6795
                if ($this->receipt->warehouse->sync_id == $this->config['warehouseWithBin']) {
                    // if user who created reciept has warehouse bin id
                    if (!empty($this->receipt->createdUser->warehouse_bin_id)) {
                        $data['WarehouseBinId'] = $this->receipt->createdUser->warehouse_bin_id;
                    } else {
                        $data['WarehouseBinId'] = $this->config['warehouseBinId'];
                    }
                }

                $bodyParams['Items'][] = $data;
            }
        }

        if (!empty($bodyParams['Items'])) {
            $response = $this->client
                ->createPurchaseOrderReceiveRequest((string)$this->receipt->sync_id, $bodyParams);
            $this->entityLog->logApiData($response);
            if (!$response->successful()) {
                $this->entityLog->addWarning("Unable to create Receiving session. SC response {$response->body()}");
            }
        }
    }


    private function syncSerialNumbers()
    {
        $receiptSerials = $this->receipt->serials()->with('serialModel.item')
            ->orderBy('id', 'asc')
            ->get();

        if ($receiptSerials->isNotEmpty()) {
            $poSerialsResponse = $this->client->getPurchaseOrderSerialsRequest(['id' => $this->receipt->sync_id]);
            $this->entityLog->logApiData($poSerialsResponse);
            if (!$poSerialsResponse->successful()) {
                $this->entityLog->addWarning("Unable to get PO serials. SC response {$poSerialsResponse->body()}");
            }
            // response about serials stored in the PO
            $poSerialReceivings = $poSerialsResponse->json();

            // map item sku to the serial numbers
            $mappedReceiptSerials = [];
            foreach ($receiptSerials as $receiptSerial) {
                if (!empty($receiptSerial->serialModel->item->sync_id)) {
                    // client asked to send serial numbers only for items with sellercloud_serial_required = true
                    if ($receiptSerial->serialModel->item->sellercloud_serial_required) {
                        $serialModel = $receiptSerial->serialModel;
                        $mappedReceiptSerials[$serialModel->item->sync_id][] = $serialModel->serial;
                    }
                }
            }

            // remove already added to SO serials from mapped list;
            foreach ($poSerialReceivings as $poSerialsReceiving) {
                $productId = $poSerialsReceiving['ProductID'];
                $serials = $poSerialsReceiving['Serials'];
                $addedNumbers = [];

                foreach ($serials as $serial) {
                    $serialNumber = $serial['SerialNumber'];
                    if ($serialNumber !== "") {
                        $addedNumbers[] = $serialNumber;
                    }
                }
                // if sku exists in the mapped list
                if (isset($mappedReceiptSerials[$productId])) {
                    $mappedReceiptSerials[$productId] = array_diff($mappedReceiptSerials[$productId], $addedNumbers);
                }
            }

            // add serials numbers in available slots of the receivings
            $bodyData = [];
            foreach ($poSerialReceivings as $poSerialsReceiving) {
                $productId = $poSerialsReceiving['ProductID'];
                $addSerials = [];
                $serials = $poSerialsReceiving['Serials'];
                foreach ($serials as $serial) {
                    if (empty($mappedReceiptSerials[$productId])) {
                        break;
                    }
                    // if has PO on sellercloud has unfilled serial numbers slots
                    if ($serial['SerialNumber'] == "") {
                        $addSerials[] = ['SerialNumber' => array_shift($mappedReceiptSerials[$productId])];
                    }
                }
                if (!empty($addSerials)) {
                    $bodyData[] = [
                        "ReceivingID" => $poSerialsReceiving['ID'],
                        "ProductID" => $poSerialsReceiving['ProductID'],
                        "SerialNumbers" => $addSerials
                    ];
                }
            }

            if (!empty($bodyData)) {
                $response = $this->client->createPurchaseOrderSerialsRequest(
                    (string)$this->receipt->sync_id,
                    ['PoSerialNumbers' => $bodyData]
                );
                $this->entityLog->logApiData($response);

                // Todo it seems that SO returns successful result even if there is an error
                // https://w3tls.net/aq7NIGbfa3c9537a116599ee5862d343e271cb.png
                if (!$response->successful()) {
                    $this->entityLog->addWarning(
                        "Unable to sync serial numbers, maybe serial length is wrong. SC response {$response->body()}"
                    );
                }
            }
        }
    }
}
