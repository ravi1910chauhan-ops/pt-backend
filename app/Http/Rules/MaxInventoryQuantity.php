<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Invoice\Invoice;
use App\Models\Warehouse\Warehouse;

/**
 * Class MaxInventoryQuantity
 *
 * @package App\Http\Rules
 */
class MaxInventoryQuantity implements ValidationCodeRule
{
    private $total;
    private $warehouseId;
    private $items;
    private ?Invoice $invoice;
    private ?int $status;

    public function __construct(?int $warehouseId, array $items, ?Invoice $invoice = null, ?int $status = null)
    {
        $this->invoice = $invoice;
        $this->warehouseId = $warehouseId;
        $this->items = $items;
        $this->status = $status;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->total = 0;
        $quantity = 0;
        $itemId = 0;
        if ($this->status === Invoice::STATUS_SALES_ORDER) {
            return true;
        }
        foreach ($this->items as $item) {
            if (isset($item['itemId']) && $item['itemId'] == $value) {
                $quantity = $item['quantity'];
                $itemId = $item['itemId'];
                break;
            }
        }
        if ($quantity && $this->warehouseId) {
            $warehouse = Warehouse::where('id', $this->warehouseId)->first();
            if ($warehouse) {
                $this->total =  $warehouse->getTotalByItem($value);
                if ($this->invoice) {
                    $invoiceItem = $this->invoice->items()->where('item_id', $itemId)->first();
                    $itemQty = $invoiceItem ? $invoiceItem->quantity : 0;
                    return $quantity <= $this->total + (int)$itemQty;
                }
                return $quantity <= $this->total;
            }
        }

        return false;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __(
            'validation.max.numeric',
            ['max' => $this->total, 'attribute' => 'Quantity']
        );
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.max.numeric';
    }
}
