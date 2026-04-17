<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Receipt;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Balance\UserBalanceService;
use App\Services\Item\RecalculateItemService;
use App\Services\Sellercloud\SyncStatus;
use App\Services\TrackingNumber\TrackingNumberService;
use App\Services\Transaction\TransactionRewardsService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class ReceiptService
 * @package App\Services\Receipt
 * @SuppressWarnings(PHPMD)
 */
class CreateReceiptService
{
    public const MAX_RETRY_TRANSACTION = 2;

    public $data = [];

    public function create(array $data, User|Authenticatable $user): null|Receipt|Model
    {
        /** @var Receipt $receipt */
        $receipt = DB::transaction(function () use ($data, $user) {
            $receipt = $this->createReceipt($data, $user);

            $this->processItems($receipt, $data, $user);
            $this->processSerials($receipt, $data);

            $this->processTrackingNumbers($receipt, $data);

            $this->recalculateReceiptFields($receipt, $data);

            $this->processRewards($receipt, $data);

            $this->processDeals($receipt, $data);

            if ($receipt->buyer) {
                (new UserBalanceService())->recalculateBalance($receipt->buyer);
            }

            return $receipt;
        }, self::MAX_RETRY_TRANSACTION);

        // replacedLog

        return $receipt;
    }

    /**
     * @param array $data
     * @param User $user
     * @return Receipt|Model
     * @throws GeneralException
     */
    protected function createReceipt(array $data, User $user): Receipt|Model
    {
        $status = Arr::get($data, 'status', Receipt::STATUS_UNVERIFIED);
        return Receipt::query()->create(
            [
                'receipt_type' => Arr::get($data, 'receiptType', Receipt::RECEIPT_TYPE_RECEIVING),
                'delivery_method' => Arr::get($data, 'deliveryMethod'),
                'warehouse_id' => Arr::get($data, 'warehouseId'),
                'no_tracking' => Arr::get($data, 'overrideNoTracking', false),
                'no_items' => Arr::get($data, 'overrideNoItems', false),
                'no_buyer' => Arr::get($data, 'overrideNoBuyer', false),
                'buyer_id' => Arr::get($data, 'buyerId'),
                'notes' => Arr::get($data, 'notes'),
                'active' => Arr::get($data, 'active', false),
                'manual_status' => Arr::get($data, 'manualStatus', false),
                'created_by' => $user->id,
                'wpo' => false,
                'status' => $status,
                'void' => $status == Receipt::STATUS_VERIFIED ? false : Arr::get($data, 'void', false)
            ]
        );
    }

    /**
     * @param Receipt|Model $receipt
     */
    protected function processTrackingNumbers(Receipt|Model $receipt, array $data): void
    {
        // (if we are doing an update)
        $receipt->trackingNumbers()->where('created_by_buyer', false)->update(['created_by' => null]);

        // (if we are doing an update) to all tracking numbers that were previously attached to this receipt
        $receipt->trackingNumbers()->update(
            [
                'receipt_id' => null,
                'received' => false,
                'verified' => false,
                'errors' => false,
            ]
        );

        $trackingIds = Arr::get($data, 'trackingNumbers', []);

        if (!empty($trackingIds)) {
            // To all tracking numbers that mentioned in request fill receipt_id, received, verified statuses
            $isVerified = $receipt->status == Receipt::STATUS_VERIFIED;
            TrackingNumber::query()
                ->whereIn('id', $trackingIds)
                ->update(['receipt_id' => $receipt->id, 'received' => true, 'verified' => $isVerified]);

            // fill buyer for all tracking numbers that were created from receipt
            $receipt->trackingNumbers()
                ->where('created_from_receipt', '=', 1)
                ->update(['buyer_id' => $receipt->buyer_id]);

            // if buyer in the tracking number is not the same as buyer in the receipt then set error flag to true
            $trackingNumbers = TrackingNumber::query()->with('receipt')->whereIn('id', $trackingIds)->get();
            foreach ($trackingNumbers as $trackingNumber) {
                $hasErrors = (new TrackingNumberService())->hasErrors($trackingNumber);
                $trackingNumber->update(['errors' => $hasErrors]);
            }
        }
    }

    protected function processRewards(Receipt|Model $receipt, array $data): void
    {
        // remove rewards that were attached before (if we are updating receipt)
        $receipt->transactionRewards()->delete();

        //  add new rewards
        $trackingNumbersIds = Arr::get($data, 'trackingNumbers', []);
        $trackingNumbers = TrackingNumber::query()->whereIn('id', $trackingNumbersIds)->get();

        if ($receipt->status == Receipt::STATUS_VERIFIED) {
            foreach ($trackingNumbers as $trackingNumber) {
                if ($trackingNumber->buyer_id == $receipt->buyer_id && $trackingNumber->created_by_buyer) {
                    (new TransactionRewardsService)->create(
                        $receipt->id,
                        (int)$trackingNumber->buyer_id,
                        1,
                        $trackingNumber->id
                    );
                    $trackingNumber->update(['reward' => true]);
                }
            }
        }
    }

    /**
     * @param Receipt|Model $receipt
     * @param array|null $items
     * @param User|null $user
     * @SuppressWarnings(PHPMD)
     */
    protected function processItems(Receipt|Model $receipt, array $data, ?User $user = null): void
    {
        $items = Arr::get($data, 'items', []);
        $itemsCollection = collect($items);
        $itemIds = $itemsCollection->pluck('itemId')->flatten(1)->toArray();

        //If we are updating receipt - delete items that were attached to receipt before and now are not in the request
        $deletedItems = $receipt->items()->whereNotIn('item_id', $itemIds)->get();
        foreach ($deletedItems as $deletedItem) {
            $deletedItem->delete();
            (new RecalculateItemService())->updateCalculatedFields($deletedItem->item);
        }

        $itemModels = Item::query()->whereIn('id', $itemIds)->get()->keyBy('id');
        $existingReceiptItems = ReceiptItem::where('receipt_id', $receipt->id)->get()->keyBy('item_id');

        if (is_array($items)) {
            foreach ($items as $item) {
                if ($itemModels->has($item['itemId'])) {
                    /** @var Item $itemModel */
                    $itemModel = $itemModels[$item['itemId']];

                    $commission = Arr::get($item, 'commission', 0) ?? 0;

                    // if ItemModel cost and comission is 0 but we updating item that was created from receipt
                    // we can update cost and commission of the itemModel from the values if the receipt item
                    if ((int)$itemModel->cost == 0
                        && (int)$itemModel->commission == 0
                        && $itemModel->created_in_receipt) {
                        $itemModel->update(
                            ['cost' => Arr::get($item, 'cost'), 'commission' => $commission]
                        );
                    }

                    // create or update receipt item
                    if ($existingReceiptItems->has($item['itemId'])) {
                        $receiptItem = $existingReceiptItems[$item['itemId']];
                    } else {
                        $receiptItem = new ReceiptItem();
                    }

                    $receiptItem->item_id = $item['itemId'];
                    $receiptItem->receipt_id = $receipt->id;
                    // receiver is not allowed to change cost or commission of the receipt item and it should
                    // be taken from the item model itself
                    if (isset($user) && $user->isReciver()) {
                        // if new item is added for recipt use cost and commission from the item
                        if (!$receiptItem->id) {
                            $receiptItem->cost = $itemModel->cost;
                            $receiptItem->commission = $itemModel->commission ?? 0;
                        }
                        // otherwise we assume
                        // that we will use cost and commission that are currently stored in $receiptItem
                    } else {
                        $receiptItem->cost = Arr::get($item, 'cost');
                        $receiptItem->commission = $commission;
                    }
                    $receiptItem->expected_qty = Arr::get($item, 'expectedQuantity') ?? 0;
                    $receiptItem->received_qty = Arr::get($item, 'receivedQuantity') ?? 0;
                    $receiptItem->total_cost = $receiptItem->getTotalPrice();
                    $receiptItem->save();


                    // TODO: recalculate only if cost or quantity has changed...
                    (new RecalculateItemService())->updateCalculatedFields($itemModel);
                };
            }
        }
    }

    protected function processDeals(Receipt $receipt, array $data): void
    {
        if (!array_key_exists('deals', $data)) {
            return;
        }

        $deals = Arr::get($data, 'deals', []);

        // Delete all existing deals for this receipt
        $receipt->deals()->delete();

        // Recreate deals
        if (!empty($deals)) {
            $receipt->deals()->createMany($deals);
        }
    }

    protected function processSerials(Receipt|Model $receipt, array $data): void
    {
        $items = Arr::get($data, 'items', []);
        $itemsCollection = collect($items);
        $serialIds = $itemsCollection->pluck('serials')->flatten(1)->toArray();

        $serials = Serial::query()->whereIn('id', $serialIds)->get();

        /** @var Serial $serial */
        foreach ($serials as $serial) {
            if (!$serial->is_used) {
                $serial->history()->delete();
            }
            SerialHistory::query()->firstOrCreate(
                [
                    'serial_id' => $serial->id,
                    'receipt_id' => $receipt->id,
                    'invoice_id' => null,
                ]
            );
        }

        // delete serials that are removed from receipt
        $serialDeleteIds = SerialHistory::query()
            ->where('receipt_id', $receipt->id)
            ->whereNotIn('serial_id', $serialIds)
            ->pluck('serial_id')->toArray();
        Serial::query()
            ->whereIn('id', $serialDeleteIds)
            ->update(['is_used' => false]);
        SerialHistory::query()
            ->where('receipt_id', $receipt->id)
            ->whereNotIn('serial_id', $serialIds)
            ->delete();


        Serial::query()
            ->whereIn('id', $serialIds)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        $overrideNoItems = Arr::get($this->data, 'overrideNoItems', false);
        if ($overrideNoItems && is_countable($serials)) {
            foreach ($serials as $serial) {
                $serial->history()->delete();
                $serial->update(['is_used' => false]);
            }
        }
    }

    protected function recalculateReceiptFields(Receipt $receipt, array $data): Receipt
    {
        // refresh needed before recalculation.Otherwise relations (items, tracking number, etc)
        // that is used for calculation can hold an outdated data
        $receipt->refresh();

        // update flags
        $receipt->no_tracking = $receipt->trackingNumbers->isEmpty();
        $receipt->no_items = $receipt->items->isEmpty();
        $receipt->no_buyer = !$receipt->buyer;
        $receipt->filter_has_serials = SerialHistory::where('receipt_id', $receipt->id)->exists();

        // if we are creating from receiving terminal. We need to automatically calculate status
        if (!array_key_exists('status', $data)) {
            $receipt->status = $this->checkStatus($receipt);
            $receipt->void = $receipt->status == Receipt::STATUS_VERIFIED ? false : $receipt->void;
        }

        $receipt->sync_status = $receipt->canSync() ? SyncStatus::SYNC_REQUIRED : SyncStatus::SUCCEED;
        $receipt->items_count = $receipt->getItemsCount();
        $receipt->items_received_qty = $receipt->getReceivedItemsQuantity();
        $receipt->items_expected_qty = $receipt->getExpectedItemsQuantity();
        $receipt->total_cost = $receipt->getTotalPrice();
        $receipt->save();

        return $receipt;
    }

    /**
     * @param Receipt|Model $receipt
     * @return int
     */
    public function checkStatus(Receipt|Model $receipt): int
    {
        $status = Receipt::STATUS_VERIFIED;

        $hasItemsWithoutCost = collect($receipt->items)->pluck('cost')->filter()->count() < count($receipt->items);

        if (($receipt->no_tracking && $receipt->delivery_method == Receipt::DELIVERY_SHIP_DIRECT)
            || $receipt->no_items || $receipt->no_buyer
            || $hasItemsWithoutCost
            || !empty($receipt->notes)
            || $this->notAllSerialsAreAttached($receipt)) {
            $status = Receipt::STATUS_UNVERIFIED;
        }

        return $status;
    }

    /*
     * If item has a serial required flag then check that all serials are attached
     */
    public function notAllSerialsAreAttached(Receipt|Model $receipt): bool
    {
        $receiptItems = $receipt->items()->with('item')->get();
        foreach ($receiptItems as $item) {
            if ($item->item->serial_required) {
                $serialCount = $item->item->serialHistories()->where('receipt_id', $receipt->id)->count();
                if ($serialCount < $item->received_qty) {
                    return true;
                }
            }
        }
        return false;
    }
}
