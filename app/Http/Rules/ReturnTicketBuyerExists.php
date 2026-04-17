<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\ReturnTask\ReturnTask;

/**
 * Class ReturnTicketBuyerExists
 *
 * @package App\Http\Rules
 */
class ReturnTicketBuyerExists implements ValidationCodeRule
{
    private ReturnTask $returnTask;
    private int $receiptId = 0;
    private ?int $buyerId;

    /**
     * @param ReturnTask $returnTask
     * @param int|null $buyerId
     */
    public function __construct(ReturnTask $returnTask, ?int $buyerId)
    {
        $this->returnTask = $returnTask;
        $this->buyerId = $buyerId;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!$this->returnTask->receipt->buyer_id && empty($this->buyerId)) {
            $this->receiptId = $this->returnTask->receipt->id;
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.buyer_exists', ['id' => $this->receiptId]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
