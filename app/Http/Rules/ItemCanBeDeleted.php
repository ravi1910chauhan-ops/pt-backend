<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Receipt\ReceiptItem;
use App\Models\Invoice\InvoiceItem;
use App\Models\Inventory\InventoryAdjustment;

/**
 * Class ItemCanBeDeleted
 *
 * @package App\Http\Rules
 */
class ItemCanBeDeleted implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $receiptItem = ReceiptItem::where('item_id', $value)->first();
        $invoiceItem = InvoiceItem::where('item_id', $value)->first();
        $inventoryAdjustment = InventoryAdjustment::where('item_id', $value)->first();

        return !$receiptItem && !$invoiceItem && !$inventoryAdjustment;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.item_can_be_deleted');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.item_can_be_deleted';
    }
}
