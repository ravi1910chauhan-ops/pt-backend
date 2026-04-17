<?php

namespace App\ModelFilters;

/**
 * Class InventoryAdjustmentFilter
 *
 * @package App\ModelFilters
 */
class InventoryAdjustmentFilter extends BaseFilter
{

    public $relations = [
        'item' => [
            'items_upc' => 'upc',
            'items_sku' => 'sku',
            'items_itemIds' => 'itemIds',
            'items_status' => 'status',
            'items_hasCost' => 'hasCost',
            'items_hasPrice' => 'hasPrice',
            'items_hasCommission' => 'hasCommission',
            'items_hasUpc' => 'hasUpc',
            'items_hasAsin' => 'hasAsin',
            'items_hasModel' => 'hasModel',
            'items_hasBrand' => 'hasBrand',
            'items_serialRequired' => 'serialRequired',
            'items_sellercloud' => 'sellercloud',
            'items_hasInventory' => 'hasInventory',
            'items_hasReceipts' => 'hasReceipts',
            'items_hasInvoices' => 'hasInvoices',
            'items_serials' => 'hasSerials',
            'items_createdAt' => 'createdAt',
            'items_receivingDate' => 'receivingDate',
            'items_warehouseId' => 'warehouseId',
        ],
    ];

    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->related('item', function ($query) use ($search) {
            return $query->where('upc', 'like', '%'.$search.'%')->orWhere('sku', 'like', '%'.$search.'%');
        });
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('inventory_adjustments.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('inventory_adjustments.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $warehouseId
     */
    public function warehouse(string $warehouseId)
    {
        $value = explode(',', $warehouseId);
        $this->whereIn('inventory_adjustments.warehouse_id', $value);
    }

    /**
     * @param string $items
     */
    public function items(string $items)
    {
        $this->whereIn('inventory_adjustments.item_id', explode(',', $items));
    }
}
