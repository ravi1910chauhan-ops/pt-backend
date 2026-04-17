<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Invoice\Invoice;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;

/**
 * Class SerialExists
 *
 * @package App\Http\Rules
 */
class SerialEntity implements ValidationCodeRule
{
    public const ENTITY_RECEIPT = 1;
    public const ENTITY_INVOICE = 2;

    private int $entity;
    private mixed $failedSerial;
    private ?int $entityId;

    /**
     * @param int $entity
     */
    public function __construct(int $entity, ?int $entityId = null)
    {
        $this->entity = $entity;
        $this->entityId = $entityId;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $serials = Serial::query()->whereIn('id', $value)->get();
        /** @var Serial $serial */
        foreach ($serials as $serial) {
            $historyCountReceipt = $serial->history()->where('receipt_id', $this->entityId)->count();
            $historyCountInvoice = $serial->history()->where('invoice_id', $this->entityId)->count();
            /** @var SerialHistory $latestHistory */
            $latestHistory = $serial->history()->latest()->first();
            $latestReceiptId = $latestHistory ? $latestHistory->receipt_id : null;
            $latestInvoiceId = $latestHistory ? $latestHistory->invoice_id : null;
            if ($this->entity == self::ENTITY_RECEIPT && $historyCountReceipt == 0) {
                if ($latestHistory && ($latestReceiptId && $latestReceiptId != $this->entityId)) {
                    $this->failedSerial = $serial;
                    return false;
                }
            }
            if ($this->entity == self::ENTITY_INVOICE && $historyCountInvoice == 0) {
                if ($latestHistory && $latestInvoiceId
                    && $latestInvoiceId != $this->entityId
                    && ((int)$latestHistory->invoice->status === Invoice::STATUS_COMPLETE
                        || $latestHistory->invoice->sync_id)) {
                    $this->failedSerial = $serial;
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->entity == self::ENTITY_RECEIPT) {
            return __('validation.serial_received', ['serial' => $this->failedSerial->serial]);
        }

        if ($this->entity == self::ENTITY_INVOICE) {
            return __('validation.serial_outgoing', ['serial' => $this->failedSerial->serial]);
        }

        return '';
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
