<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Helpers\FloatComparator;
use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Services\Balance\UserBalanceService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class PaymentAmount
 *
 * @package App\Http\Rules
 */
class PaymentAmount implements ValidationCodeRule
{
    private float $balance;
    private mixed $userId;
    private int $status;
    private float $paymentAmount;
    private mixed $checkAmount;
    private bool $minValue = false;

    protected const MIN_AMOUNT_VALUE = 25;

    private array|Collection $payments;

    public function __construct(mixed $userId, int $status, mixed $payment = null, mixed $checkAmount = null)
    {
        $this->payments = [];
        if (is_array($payment) && !empty($payment)) {
            $this->payments = Payment::query()->whereIn('id', $payment)->get();
        } else {
            $this->userId = $userId;
            $this->paymentAmount = $payment ? (float)$payment->amount : 0.00;
        }
        $this->status = !$status && $payment ? (int)$payment->status : $status;
        $this->checkAmount = $checkAmount;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!empty($this->payments)) {
            foreach ($this->payments as $payment) {
                $this->userId = $payment->user->id;
                $this->paymentAmount = (double)$payment->amount;
                $validationResult = $this->validateAmount($attribute, $value);
                if (!$validationResult) {
                    return false;
                }
            }
        }

        return $this->validateAmount($attribute, $value);
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    private function validateAmount($attribute, $value): bool
    {
        if (!$this->checkAmount && (double)$value < self::MIN_AMOUNT_VALUE
            && !in_array($this->status, [Payment::STATUS_HOLD, Payment::STATUS_VOID])) {
            $this->minValue = true;
            return false;
        }

        if (in_array($this->status, [Payment::STATUS_HOLD, Payment::STATUS_VOID])) {
            return true;
        }

        if ($this->checkAmount) {
            $value = $this->paymentAmount;
        }

        $user = User::query()->where('id', $this->userId)->first();
        if ($user) {
            $currentBalance = (new UserBalanceService())->getBalance($user);
            $this->balance = round((double)$currentBalance, 2) + round($this->paymentAmount, 2);
        } else {
            $this->balance = (new UserBalanceService())->getBalance(Auth::user());
        }

        // there was an issue with comparing two float numbers, so we introduced FloatComparator helper
        if (FloatComparator::greaterThan((double)$value, $this->balance)) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->minValue) {
            return __('validation.min_max_integer_min', ['value' => self::MIN_AMOUNT_VALUE]);
        }

        if ($this->checkAmount) {
            return __('validation.min_max_integer_max', ['value' => round($this->balance, 2), 'attribute' => 'Amount']);
        }

        return __('validation.min_max_integer_max', ['value' => round($this->balance, 2)]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.min_max_integer_max';
    }
}
