<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Payment;

use App\Helpers\FloatComparator;
use App\Http\Requests\Api\Payment\PaymentChange;
use App\Http\Requests\Api\Payment\PaymentList;
use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Services\Balance\UserBalanceService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/**
 * Class PaymentService
 * @package App\Services\Payment
 */
class PaymentService
{
    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return Payment
     */
    public function create(array $data, User|Authenticatable $user): Payment
    {
        try {
            DB::beginTransaction();

            $checkType = Arr::get($data, 'type');
            $checkNumber = Arr::get($data, 'checkNumber');
            if (in_array($checkType, [Payment::TYPE_QUICK_PAY, Payment::TYPE_ACH, Payment::TYPE_WIRE])) {
                $checkNumber = null;
            }

            if (Arr::get($data, 'isCreate')) {
                /** @var User $buyerUser */
                $buyerUser = User::query()->where('id', Arr::get($data, 'userId'))->first();
                $userBalance = $buyerUser ? $buyerUser->balance : 0.00;
            } else {
                $userBalance = $user->balance;
            }

            $historicalBalance = $userBalance - (double)Arr::get($data, 'amount');

            $queryArr = [
                'user_id' => $user->id,
                'type' => Arr::get($data, 'type'),
                'status' => Payment::STATUS_REQUESTED,
                'amount' => Arr::get($data, 'amount'),
                'historical_balance' => $historicalBalance,
                'echeck_email' => Arr::get($data, 'echeckEmail'),
                'payto_fullname' => Arr::get($data, 'payToFullName'),
                'memo' => Arr::get($data, 'memo'),
                'notes' => Arr::get($data, 'notes'),
                'ach' => Arr::get($data, 'achNumber'),
                'routing_number' => Arr::get($data, 'routingNumber'),
                'ach_type' => Arr::get($data, 'achType'),
                'ach_name' => Arr::get($data, 'achFullName'),
                'address' => Arr::get($data, 'address'),
                'apt' => Arr::get($data, 'apt'),
                'city' => Arr::get($data, 'city'),
                'state' => Arr::get($data, 'state'),
                'zip' => Arr::get($data, 'zip'),
                'check_number' => $checkNumber,
            ];

            if (Arr::get($data, 'isCreate')) {
                $queryArr['user_id'] = Arr::get($data, 'userId');
                $queryArr['receipt_id'] = Arr::get($data, 'receiptId');
                $queryArr['status'] = Arr::get($data, 'status');
                $queryArr['address2'] = Arr::get($data, 'address2');
            }

            if ($queryArr['status'] == Payment::STATUS_SENT) {
                $queryArr['sent_at'] = time();
            }

            $payment = Payment::create($queryArr);
            (new UserBalanceService())->recalculateBalance($payment->user);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new $e;
        }

        // replacedLog

        return $payment;
    }

    /**
     * @param Payment $payment
     * @return Payment
     */
    public function delete(Payment $payment): Payment
    {
        try {
            DB::beginTransaction();

            $payment->delete();
            (new UserBalanceService())->recalculateBalance($payment->user);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
        // replacedLog

        return $payment;
    }

    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return Payment
     */
    public function update(Payment $payment, array $data): Payment
    {
        try {
            DB::beginTransaction();

            $prevUser = $payment->user;
            $checkType = Arr::get($data, 'type');
            $checkNumber = Arr::get($data, 'checkNumber');
            if (in_array($checkType, [Payment::TYPE_QUICK_PAY, Payment::TYPE_ACH, Payment::TYPE_WIRE])) {
                $checkNumber = null;
            }

            $queryArr = [
                'user_id' => Arr::get($data, 'userId'),
                'type' => $checkType,
                'receipt_id' => Arr::get($data, 'receiptId'),
                'status' => Arr::get($data, 'status'),
                'amount' => Arr::get($data, 'amount'),
                'echeck_email' => Arr::get($data, 'echeckEmail'),
                'payto_fullname' => Arr::get($data, 'payToFullName'),
                'memo' => Arr::get($data, 'memo'),
                'notes' => Arr::get($data, 'notes'),
                'ach' => Arr::get($data, 'achNumber'),
                'routing_number' => Arr::get($data, 'routingNumber'),
                'ach_type' => Arr::get($data, 'achType'),
                'ach_name' => Arr::get($data, 'achFullName'),
                'address' => Arr::get($data, 'address'),
                'address2' => Arr::get($data, 'address2'),
                'apt' => Arr::get($data, 'apt'),
                'city' => Arr::get($data, 'city'),
                'state' => Arr::get($data, 'state'),
                'zip' => Arr::get($data, 'zip'),
                'check_number' => $checkNumber,
            ];

            if ($queryArr['status'] == Payment::STATUS_SENT) {
                $queryArr=[
                    'status' => Arr::get($data, 'status'),
                    'notes' => Arr::get($data, 'notes'),
                    'receipt_id' => Arr::get($data, 'receiptId'),
                ];
            }

            if ($queryArr['status'] == Payment::STATUS_SENT && ($payment->sent_at == 0)) {
                $queryArr['sent_at'] = time();
            }

            $payment->update($queryArr);

            $payment->refresh();

            // if payment user is changed we need to recalculate balance(and historical balance) of both users
            // TODO: How to handle this case in log
            (new UserBalanceService())->recalculateBalance($payment->user);
            if ($prevUser && $prevUser->id != $payment->user?->id) {
                (new UserBalanceService())->recalculateBalance($prevUser);
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // replacedLog

        return $payment;
    }

    /**
     * @param Payment $payment
     * @param array $data
     * @param PaymentChange $request
     * @return Payment
     */
    public function change(Payment $payment, array $data, PaymentChange $request): Payment
    {
        foreach ($data as $key => $value) {
            if (isset($request->rules()[$key])) {
                $payment->{$payment->mapField($key)} = $value;
                if ($key == 'status' && $value == Payment::STATUS_SENT && $payment->sent_at == 0) {
                    $payment->sent_at = time();
                }
            }
            if ($key == 'checkNumber' && $value == null) {
                $payment->check_number = null;
            }
        }
        if (in_array($payment->type, [Payment::TYPE_QUICK_PAY, Payment::TYPE_ACH, Payment::TYPE_WIRE])) {
            $payment->check_number = null;
        }

        try {
            DB::beginTransaction();

            $payment->save();
            (new UserBalanceService())->recalculateBalance($payment->user);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $payment;
    }

    /**
     * @param Payment $payment
     * @return Payment
     */
    public function changePaymentOrder(Payment $payment): Payment
    {
        $total = Payment::where('type', $payment->type)
            ->where('check_number', '!=', null)
            ->orderBy('check_number', 'desc')
            ->get()->pluck('check_number')->toArray();
        $payment->check_number = reset($total) + 1;
        if (in_array($payment->type, [Payment::TYPE_QUICK_PAY, Payment::TYPE_ACH, Payment::TYPE_WIRE])) {
            $payment->check_number = null;
        }
        $payment->save();
        return $payment;
    }

    /**
     * @param array $data
     * @return bool
     */
    public function changePaymentOrderAll(array $data): bool
    {
        $type = Arr::get($data, 'type');
        $query = Payment::where('type', $type)
            ->where('check_number', '!=', null)
            ->orderBy('id', 'desc');

        $queryAll = Payment::where('type', $type)
            ->select(DB::raw('payments.*, users.uid as uid'))
            ->leftJoin('users', 'payments.user_id', 'users.id')
            ->where('payments.check_number', '=', null)
            ->where('payments.status', '=', Payment::STATUS_PROCESSING);

        $createdDate = Arr::get($data, 'createdDate');
        if ($createdDate) {
            $dates = explode(',', $createdDate);
            if (count($dates) === 1) {
                $from = (int)$dates[0];
                $queryAll->where('payments.created_at', '=', $from);
            }
            if (count($dates) === 2) {
                $from = (int)$dates[0];
                $to = (int)$dates[1];
                $queryAll->whereBetween('payments.created_at', [$from, $to]);
            }
        }

        $page = Arr::get($data, 'page', 1);
        $perPage = Arr::get($data, 'perPage', Config::get('app.defaultPerPage'));
        $sort = Arr::get($data, 'sort', '-createdAt');
        $sortOrder = $sort && $sort[0] === '-' ? 'DESC' : 'ASC';
        $queryAll->byOrder('payments.created_at', $sortOrder, (new PaymentList)
            ->getFieldName($sort))->paginate($perPage, ['*'], 'page', $page);

        $max = (int)$query->max('check_number');
        $all = $queryAll->get();
        foreach ($all as $model) {
            $max = $max + 1;
            $model->check_number = $max;
            $model->save();
        }
        return true;
    }

    /**
     * @param array $data
     * @return void
     */
    public function changePaymentBulk(array $data): void
    {
        $status = Arr::get($data, 'status');

        try {
            DB::beginTransaction();

            Payment::query()->whereIn('id', $data['ids'])
                ->update(['status' => $status]);

            if ($status == Payment::STATUS_VOID) {
                // recalculate balance and historical balance of all distinct users from the selected payments ids
                $userIds = Payment::query()
                    ->select('user_id')
                    ->whereIn('id', $data['ids'])
                    ->distinct()
                    ->pluck('user_id');

                $users = User::whereIn('id', $userIds)->get();
                foreach ($users as $user) {
                    (new UserBalanceService())->recalculateBalance($user);
                }
                // TODO: Add logging for balance change
            }

            if ($status === Payment::STATUS_SENT) {
                Payment::query()->whereIn('id', $data['ids'])
                    ->update(['sent_at' => time()]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * @return void
     */
    public function recalculateHistoricalBalance(User $user): void
    {
        /** @var Payment $lastPayment */
        $lastPayment = Payment::query()
            ->where('user_id', $user->id)
            ->whereNotIn('status', [Payment::STATUS_VOID, Payment::STATUS_SENT])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastPayment) {
            return;
        }
        $balance = $user->balance;

        DB::beginTransaction();
        try {
            if (!FloatComparator::equal((double)$lastPayment->historical_balance, $balance)) {
                // update last payment
                $lastPayment->historical_balance = $balance;
                $lastPayment->update();
            }

            $laterPayments = Payment::query()
                ->where('user_id', $user->id)
                ->whereNotIn('status', [Payment::STATUS_VOID, Payment::STATUS_SENT])
                ->where('id', '!=', $lastPayment->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $previousPayment = $lastPayment;
            if (!empty($laterPayments)) {
                foreach ($laterPayments as $payment) {
                    $newHistoricalBalance = $previousPayment->historical_balance + $previousPayment->amount;
                    $newHistoricalBalance = round($newHistoricalBalance, 2);

                    if (!FloatComparator::equal((double)$payment->historical_balance, $newHistoricalBalance)) {
                        $payment->historical_balance = $newHistoricalBalance;
                        $payment->save();
                    }

                    $previousPayment = $payment;
                }
            }

            DB::commit();
            // all good
        } catch (\Exception $e) {
            DB::rollback();
        }
    }
}
