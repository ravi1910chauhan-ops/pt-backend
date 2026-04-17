<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Receipt;

use App\Http\Requests\Api\Receiving\ReceivingPackageItems;
use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class ReceiptService
 * @package App\Services\Receipt
 * @SuppressWarnings(PHPMD)
 */
class ReceiptService
{
    public const VOID_FLAG = 1;
    public const ACTIVE_FLAG = 2;

    public $data = [];

    /**
     * @param Receipt $receipt
     * @param array $data
     * @return Receipt
     */
    public function voidActive(Receipt $receipt, array $data): Receipt
    {
        $property = Arr::get($data, 'property');
        $value = Arr::get($data, 'value');

        if ($property === self::VOID_FLAG) {
            $receipt->void = $value;
        }

        if ($property === self::ACTIVE_FLAG) {
            $receipt->active = $value;
        }

        if ($receipt->void == true) {
            $receipt->status = Receipt::STATUS_UNVERIFIED;
        }

        $receipt->save();
        return $receipt;
    }

    /**
     * @param TrackingNumber $trackingNumber
     * @return Model|Receipt
     */
    public function searchByTrackingNumber(TrackingNumber $trackingNumber): Model|Receipt
    {
        return $trackingNumber->receipt()->first();
    }

    /**
     * @param Receipt $receipt
     * @param ReceivingPackageItems $request
     * @return Collection|null
     */
    public function getPackageItems(Receipt $receipt, ReceivingPackageItems $request): ?Collection
    {
        if (!$receipt || $receipt->no_items) {
            return null;
        }
        $sortQuery = 'items.sku ASC';

        if ($request->getSortField() && $request->getSortOrder()) {
            $sortQuery = 'receipt_items.' . $request->getSortField() . ' ' . $request->getSortOrder();
        }

        return $receipt->items()->join('items', 'items.id', 'item_id')
            ->select(DB::raw('receipt_items.*, items.sku'), DB::raw('receipt_items.*, items.sku'))
            ->orderByRaw($sortQuery)->get();
    }

    /**
     * @param Receipt $receipt
     * @param User $prevBuyer
     * @return void
     */
    public function checkBuyerChanged(Receipt $receipt, User $prevBuyer = null): void
    {
        if ($receipt->returnTask    ) {
            if ($prevBuyer && $receipt->buyer_id !== $prevBuyer->id &&
                empty($receipt->returnTask->created_by)) {
                $receipt->returnTask->update(['created_by' => $prevBuyer->id]);
            }
            if (!empty($receipt->buyer_id) && $receipt->returnTask->ticket) {
                $receipt->returnTask->ticket->update(['buyer_id' => $receipt->buyer_id]);
            }
        }
    }
}
