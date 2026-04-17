<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Receipt;

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Services\Balance\UserBalanceService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class ReceiptService
 * @package App\Services\Receipt
 * @SuppressWarnings(PHPMD)
 */
class UpdateReceiptService extends CreateReceiptService
{
    public function update(Receipt $receipt, array $data, ?User $user = null): null|Receipt
    {
        $receipt = DB::transaction(function () use ($data, $receipt, $user) {
            $prevBuyer = $receipt->buyer;

            $this->data = $data;
            $this->updateReceiptEntity($receipt, $data);

            $this->processItems($receipt, $data, $user);
            $this->processSerials($receipt, $data);

            $this->processTrackingNumbers($receipt, $data);

            $this->recalculateReceiptFields($receipt, $data);

            $this->processRewards($receipt, $data);

            $this->processDeals($receipt, $data);

            // if buyer is changed we need to recalculate balance(and historical balance) of both buyers
            // TODO: What to do with logs in this case
            (new UserBalanceService())->recalculateBalance($receipt->buyer);
            if ($prevBuyer && $prevBuyer->id != $receipt->buyer?->id) {
                (new UserBalanceService())->recalculateBalance($prevBuyer);
            }

            return $receipt;
        }, self::MAX_RETRY_TRANSACTION);

        // replacedLog

        DB::statement("
            UPDATE deal_commitment_items dci
            JOIN deal_items di ON di.id = dci.deal_item_id
            JOIN receipt_items ri ON ri.item_id = di.item_id
            JOIN receipts r ON ri.receipt_id = r.id
            SET 
                dci.receive_qty = ri.received_qty
            WHERE r.id = ?
        ", [$receipt->id]);


        return $receipt;
    }

    /**
     * @param Receipt $receipt
     * @param array $data
     */
    protected function updateReceiptEntity(Receipt $receipt, array $data): Receipt
    {
        $receiptType = Arr::get($data, 'receiptType');
        $wpo = $receipt->wpo;
        if ($wpo == false && $receipt->receipt_type == Receipt::RECEIPT_TYPE_ORDER &&
            $receiptType == Receipt::RECEIPT_TYPE_RECEIVING) {
            $wpo = true;
        }

        $status = Arr::get($data, 'status', Receipt::STATUS_UNVERIFIED);
        $receipt->update(
            [
                'receipt_type' => $receiptType ?? $receipt->receipt_type,
                'delivery_method' => Arr::get($data, 'deliveryMethod') ?? $receipt->delivery_method,
                'warehouse_id' => Arr::get($data, 'warehouseId') ?? $receipt->warehouse_id,
                'no_tracking' => Arr::get($data, 'overrideNoTracking', false) ?? $receipt->no_tracking,
                'no_items' => Arr::get($data, 'overrideNoItems', false) ?? $receipt->no_items,
                'no_buyer' => Arr::get($data, 'overrideNoBuyer', false) ?? $receipt->no_buyer,
                'buyer_id' => Arr::get($data, 'buyerId'),
                'manual_status' => Arr::get($data, 'manualStatus', false),
                'notes' => Arr::get($data, 'notes'),
                'wpo' => $wpo,
                'status' => $status,
                'void' => $status == Receipt::STATUS_VERIFIED ? false : Arr::get($data, 'void', $receipt->void)
            ]
        );

        return $receipt;
    }
}
