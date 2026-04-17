<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\CreditCharge;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Services\Balance\UserBalanceService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class CreditChargeService
 * @package App\Services\CreditCharge
 */
class CreditChargeService
{
    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return CreditCharge|Model
     * @throws GeneralException
     */
    public function create(array $data, User|Authenticatable $user): CreditCharge|Model
    {
        /** @var CreditCharge $creditCharge */
        $creditCharge = DB::transaction(function () use ($data, $user) {
            $creditCharge = $this->createCreditCharge($data, $user);

            (new UserBalanceService())->recalculateBalance($creditCharge->buyer);
            return $creditCharge;
        });
        // replacedLog

        return $creditCharge;
    }

    /**
     * @param CreditCharge $creditCharge
     * @param array $data
     * @return CreditCharge|Model
     * @throws GeneralException
     */
    public function update(CreditCharge $creditCharge, array $data): CreditCharge|Model
    {
        $creditCharge = DB::transaction(function () use ($creditCharge, $data) {
            $prevBuyer = $creditCharge->buyer;
            $this->updateCreditCharge($creditCharge, $data);

            $creditCharge->refresh();

            // if buyer is changed we need to recalculate balance(and historical balance) of both buyers
            (new UserBalanceService())->recalculateBalance($creditCharge->buyer);
            if ($prevBuyer && $prevBuyer->id != $creditCharge->buyer?->id) {
                (new UserBalanceService())->recalculateBalance($prevBuyer);
            }

            return $creditCharge;
        });

        // TODO: how to deal with situation when buyer is changed in logs
        // replacedLog
        return $creditCharge;
    }

    /**
     * @param array $data
     * @param User $user
     * @return CreditCharge|Model
     */
    private function createCreditCharge(array $data, User $user): CreditCharge|Model
    {
        return CreditCharge::query()->create(
            [
                'type' => Arr::get($data, 'type'),
                'amount' => Arr::get($data, 'amount'),
                'buyer_id' => Arr::get($data, 'buyerId'),
                'notes' => Arr::get($data, 'notes'),
                'created_by' => $user->id,
            ]
        );
    }

    /**
     * @param CreditCharge $creditCharge
     * @param array $data
     * @return void
     */
    private function updateCreditCharge(CreditCharge $creditCharge, array $data): void
    {
        $creditCharge->update(
            [
                'type' => Arr::get($data, 'type'),
                'amount' => Arr::get($data, 'amount'),
                'buyer_id' => Arr::get($data, 'buyerId'),
                'notes' => Arr::get($data, 'notes'),
            ]
        );
    }

    public function delete(CreditCharge $creditCharge): CreditCharge
    {
        $creditCharge = DB::transaction(function () use ($creditCharge) {
            $creditCharge->delete();

            (new UserBalanceService())->recalculateBalance($creditCharge->buyer);
            return $creditCharge;
        });

        // replacedLog
        return $creditCharge;
    }
}
