<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;

/**
 * Class ZeroInventoryQuantity
 *
 * @package App\Http\Rules
 */
class ZeroInventoryQuantity implements ValidationCodeRule
{
    private $total;
    private $warehouseId;
    private $items;
    private $sku;
    private ?Invoice $invoice;
    private ?string $warehouseIdText = '';
    private ?int $status;

    public function __construct(?int $warehouseId, array $items = [], ?Invoice $invoice = null, ?int $status = null)
    {
        $this->warehouseId = $warehouseId;
        $this->items = $items;
        $this->invoice = $invoice;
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
        $invoiceItemQty = 0;
        if ($this->status === Invoice::STATUS_SHIPPING || $this->status === Invoice::STATUS_COMPLETE) {
            return true;
        }
        if ($this->warehouseId) {
            $warehouse = Warehouse::where('id', $this->warehouseId)->first();
            if ($warehouse) {
                $item = Item::where('id', $value)->first();
                $this->total =  $warehouse->getTotalByItem($item->id);
                $this->sku = $item->sku;
                $this->warehouseIdText = $warehouse->warehouse_id;
                if ($this->invoice) {
                    $invoiceItem = $this->invoice->items()->where('item_id', $item->id)->first();
                    $invoiceItemQty = $invoiceItem ? $invoiceItem->quantity : 0;
                }
                return $this->total + $invoiceItemQty > 0;
            }
        }

        return false;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return  __(
            'validation.item_quantity_required',
            ['sku' => $this->sku ? strtoupper($this->sku) : '', 'warehouseId' => $this->warehouseIdText]
        );
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.item_quantity_required';
    }
}
