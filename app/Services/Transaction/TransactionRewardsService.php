<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Transaction;

use App\Helpers\ConstantHelper;
use App\Models\Transaction\TransactionRewards;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TransactionRewardsService
 * @package App\Services\Transaction
 */
class TransactionRewardsService
{
    /**
     * @param int $receiptId
     * @param int|null $userId
     * @param int $trackingIdsCount
     * @param int $trackingId
     * @return TransactionRewards|Model
     */
    public function create(
        int $receiptId,
        ?int $userId,
        int $trackingIdsCount,
        int $trackingId = 0
    ): TransactionRewards|Model {
        $reward = TransactionRewards::query()->create(
            [
                'user_id' => $userId,
                'receipt_id' => $receiptId,
                'tracking_id' => $trackingId,
                'amount' => ConstantHelper::BUYER_REWARD * $trackingIdsCount,
            ]
        );
        return $reward;
    }
}
