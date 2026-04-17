<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Invoice;

use App\Exceptions\GeneralException;
use App\Http\Requests\Api\Invoice\InvoicePackageItems;
use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Services\Balance\UserBalanceService;
use App\Services\Item\RecalculateItemService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class InvoiceService
 * @package App\Services\Invoice
 */
class InvoiceService
{
    public const MAX_RETRY_TRANSACTION = 2;

    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return Invoice|Model
     * @throws GeneralException
     */
    public function create(array $data, User|Authenticatable $user): Invoice|Model
    {
        /** @var Invoice $invoice */

        $invoice = DB::transaction(function () use ($data, $user) {
            $invoice = $this->createInvoice($data, $user);

            $this->processTrackingNumbers($invoice, Arr::get($data, 'trackingNumbers'));

            $this->processInvoiceItems($invoice, Arr::get($data, 'items'));

            $this->processSerials($invoice, Arr::get($data, 'items'));

            $this->recalculateInvoice($invoice);

            (new UserBalanceService())->recalculateBalance($invoice->buyer);

            return $invoice;
        }, self::MAX_RETRY_TRANSACTION);


        // replacedLog

        $invoice->refresh();
        return $invoice;
    }

    public function recalculateInvoice(Invoice $invoice): Invoice
    {
        // refresh needed before recalculation.Otherwise relations (items, tracking number, etc)
        // that is used for calculation can hold an outdated data
        $invoice->refresh();

        $invoice->filter_has_serials = SerialHistory::where('invoice_id', $invoice->id)->exists();

        $invoice->items_count = $invoice->getItemsCount();
        $invoice->items_quantity = $invoice->getItemsQuantity();
        $invoice->total_cost = $invoice->getTotalPrice();
        $invoice->save();

        return $invoice;
    }

    /**
     * @param Invoice $invoice
     * @param array $data
     * @return Invoice|Model
     * @throws GeneralException
     */
    public function update(Invoice $invoice, array $data): Invoice|Model
    {
        $invoice = DB::transaction(function () use ($invoice, $data) {
            $prevBuyer = $invoice->buyer;

            $this->updateInvoice($invoice, $data);

            $this->processTrackingNumbers($invoice, Arr::get($data, 'trackingNumbers', []));

            $this->processInvoiceItems($invoice, Arr::get($data, 'items', []));

            $this->processSerials($invoice, Arr::get($data, 'items', []));

            $this->recalculateInvoice($invoice);

            // if payment user is changed we need to recalculate balance(and historical balance) of both users
            // TODO: How to handle this case in log
            (new UserBalanceService())->recalculateBalance($invoice->buyer);
            if ($prevBuyer && $prevBuyer->id != $invoice->buyer?->id) {
                (new UserBalanceService())->recalculateBalance($prevBuyer);
            }

            return $invoice;
        }, self::MAX_RETRY_TRANSACTION);

        // replacedLog

        return $invoice;
    }

    /**
     * @param array $data
     * @param User $user
     * @return Invoice|Model
     */
    private function createInvoice(array $data, User $user): Invoice|Model
    {
        return Invoice::query()->create(
            [
                'status' => Arr::get($data, 'status'),
                'due_date' => Arr::get($data, 'dueDate'),
                'warehouse_id' => Arr::get($data, 'warehouseId'),
                'buyer_id' => Arr::get($data, 'buyerId'),
                'notes' => Arr::get($data, 'notes'),
                'created_by' => $user->id,
            ]
        );
    }

    /**
     * @param Invoice $invoice
     * @param array $data
     * @return void
     */
    private function updateInvoice(Invoice $invoice, array $data): void
    {
        $invoice->update(
            [
                'status' => Arr::get($data, 'status'),
                'due_date' => Arr::get($data, 'dueDate'),
                'warehouse_id' => Arr::get($data, 'warehouseId'),
                'buyer_id' => Arr::get($data, 'buyerId'),
                'notes' => Arr::get($data, 'notes'),
                'updated_at' => time(),
            ]
        );
    }

    /**
     * @param Invoice|Model $invoice
     * @param array $trackingIds
     */
    private function processTrackingNumbers(Invoice|Model $invoice, array $trackingIds): void
    {
        // unset invoice_id in all previous tracking numbers
        $invoice->trackingNumbers()->update(['invoice_id' => null]);

        // set invoice_id in all current tracking numbers
        InvoiceTrackingNumber::query()->whereIn('id', $trackingIds)->update(['invoice_id' => $invoice->id]);
    }

    /**
     * @param Invoice|Model $invoice
     * @param array $items
     */
    private function processInvoiceItems(Invoice|Model $invoice, array $items): void
    {
        $itemsCollection = collect($items);
        $itemIds = $itemsCollection->pluck('itemId')->flatten(1)->toArray();

        // Delete all items that are not in the current request
        $deletedItems = $invoice->items()->whereNotIn('item_id', $itemIds)->get();
        foreach ($deletedItems as $deletedItem) {
            $deletedItem->delete();
            (new RecalculateItemService())->updateCalculatedFields($deletedItem->item);
        }

        foreach ($items as $item) {
            $invoiceItem = InvoiceItem::query()->updateOrCreate(
                [
                    'item_id' => $item['itemId'],
                    'invoice_id' => $invoice->id,
                ],
                [
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'created_at' => time(),
                    'updated_at' => time()
                ]
            );

            // TODO: recalculate only if cost or quantity has changed...
            (new RecalculateItemService())->updateCalculatedFields($invoiceItem->item);
        }
    }

    public function processSerials(Invoice|Model $invoice, array $items)
    {
        $serialIds = collect($items)->pluck('serials')->flatten(1)->toArray();

        $serials = Serial::query()->whereIn('id', $serialIds)->get();

        /** @var Serial $serial */
        foreach ($serials as $serial) {
            if (!$serial->is_used) {
                $serial->history()->delete();
            }
            SerialHistory::query()->firstOrCreate(
                [
                    'serial_id' => $serial->id,
                    'receipt_id' => null,
                    'invoice_id' => $invoice->id,
                ]
            );
        }

        SerialHistory::query()
            ->where('invoice_id', $invoice->id)
            ->whereNotIn('serial_id', $serialIds)
            ->delete();

        Serial::query()
            ->whereIn('id', $serialIds)
            ->where('is_used', false)
            ->update(['is_used' => true]);
    }

    /**
     * @param Invoice $invoice
     * @param InvoicePackageItems $request
     * @return Collection|null
     */
    public function getPackageItems(Invoice $invoice, InvoicePackageItems $request): ?Collection
    {
        if (!$invoice) {
            return null;
        }
        $sortQuery = 'items.sku ASC';

        if ($request->getSortField() && $request->getSortOrder()) {
            $sortQuery = $request->getSortField() . ' ' . $request->getSortOrder();
        }

        return $invoice->items()->join('items', 'items.id', 'item_id')
            ->select(DB::raw('invoice_items.*, items.sku,' .
                '(invoice_items.quantity*invoice_items.price) AS total_price'))
            ->orderByRaw($sortQuery)->get();
    }

    /**
     * Deletes invoice and invoice items.
     * Recalculates inventory and calculatedCost for deleted items
     * Recalculates inventory and total cost of the warehouse
     */
    public function delete(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            // storing items
            $itemIds = $invoice->items()->select('item_id')->pluck('item_id')->toArray();
            /** @var Item $items */
            $items = Item::whereIn('id', $itemIds)->get();

            // delete invoice
            $invoice->delete();

            foreach ($items as $item) {
                (new RecalculateItemService())->updateCalculatedFields($item);
            }

            Serial::query()->whereDoesntHave('history')->delete();

            (new UserBalanceService())->recalculateBalance($invoice->buyer);
        });

        // replacedLog
    }
}
