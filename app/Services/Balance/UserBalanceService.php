<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Balance;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\LogActionBalance\LogActionsBalance;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Services\Payment\PaymentService;

/**
 * Class UserBalanceService
 * @package App\Services\Transaction
 */
class UserBalanceService
{
    /**
     * @return float
     */
    public function getBalance(User $user): float
    {
        $balance = $this->getReceiptCompensation($user) + $this->getRewards($user) + $this->getCredits($user)
            - $this->getPayments($user) - $this->getInvoices($user) - $this->getCharges($user);

        return round($balance, 2);
    }

    /**
     * @return float
     */
    public function getRewards(User $user): float
    {
        return (double)$user->rewards()->sum('amount');
    }

    /**
     * @return float
     */
    public function getPayments(User $user): float
    {
        return (double)$user->payments()->where('status', '!=', Payment::STATUS_VOID)->sum('amount');
    }

    public function getReceiptCompensation(User $user): float
    {
        $totalSum = (double)$user->receipts()
            ->where('status', Receipt::STATUS_VERIFIED)
            ->where('receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->sum('total_cost');
        // if no receipts and $totalSum is null - then make it 0
        $totalSum = $totalSum ?? 0;

        return round($totalSum, 2);
    }

    public function getInvoices(User $user): float
    {
        $totalSum = (double)$user->invoices()
            ->where('status', Invoice::STATUS_COMPLETE)
            ->sum('total_cost');

        // if no invoices and $totalSum is null - then make it 0
        $totalSum = $totalSum ?? 0;

        return round($totalSum, 2);
    }

    /**
     * @return float
     */
    public function getCredits(User $user): float
    {
        return (double)$user->credits()->sum('amount');
    }

    /**
     * @return float
     */
    public function getCharges(User $user): float
    {
        return (double)$user->charges()->sum('amount');
    }

    /**
     * @param User|null $user
     * @return void
     */
    public function recalculateBalance(?User $user): void
    {
        if (!$user) {
            return;
        }

        $balanceBefore = $user->balance;

        $balance = $this->getBalance($user);
        $user->balance = $balance;
        $user->update(['balance']);

        LogActionsBalance::log($user->id, $balanceBefore, $balance);

        (new PaymentService())->recalculateHistoricalBalance($user);
    }
}
