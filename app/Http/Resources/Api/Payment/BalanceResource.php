<?php

namespace App\Http\Resources\Api\Payment;

use App\Services\Balance\UserBalanceService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BalanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $balanceService = new UserBalanceService();
        $user = $this->resource;
        return [
            'total' => (double)$balanceService->getBalance($user),
            'rewards' => (double)$balanceService->getRewards($user),
            'receipts' => (double)$balanceService->getReceiptCompensation($user),
            'credits' => (double)$balanceService->getCredits($user),
            'charges' => (double)$balanceService->getCharges($user),
            'invoices' => (double)$balanceService->getInvoices($user),
            'payments' => (double)$balanceService->getPayments($user),
        ];
    }
}
