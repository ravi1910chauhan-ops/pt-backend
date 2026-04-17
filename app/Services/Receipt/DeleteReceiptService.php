<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Receipt;

use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Services\Balance\UserBalanceService;
use App\Services\Item\RecalculateItemService;
use Illuminate\Support\Facades\DB;

/**
 * Class ReceiptService
 * @package App\Services\Receipt
 * @SuppressWarnings(PHPMD)
 */
class DeleteReceiptService extends CreateReceiptService
{
    public function delete(Receipt $receipt)
    {
        $receipt = DB::transaction(function () use ($receipt) {
            $receiptItems = $receipt->items;
            $receipt->delete();

            foreach ($receiptItems as $receiptItem) {
                (new RecalculateItemService())->updateCalculatedFields($receiptItem->item);
            }

            Serial::query()
                ->whereDoesntHave('history')
                ->delete();

            (new UserBalanceService())->recalculateBalance($receipt->buyer);
            return $receipt;
        });

        // replacedLog
    }
}
