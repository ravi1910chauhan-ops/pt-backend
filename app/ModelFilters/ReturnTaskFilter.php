<?php

namespace App\ModelFilters;

use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\Warehouse\Warehouse;

/**
 * Class ReceiptFilter
 *
 * @package App\ModelFilters
 */
class ReturnTaskFilter extends BaseFilter
{
    public $relations = [
        'itemModels' => [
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
     * @param bool $tracking
     */
    public function tracking(bool $tracking)
    {
        if ($tracking) {
            $this->whereHas('trackingNumbers');
        } else {
            $this->whereDoesntHave('trackingNumbers');
        }
    }

    /**
     * @param bool $rmaTracking
     */
    public function rmaTracking(bool $rmaTracking)
    {
        if ($rmaTracking) {
            $this->whereHas('rmaTrackings');
        } else {
            $this->whereDoesntHave('rmaTrackings');
        }
    }

    /**
     * @param string $type
     */
    public function type(string $type)
    {
        $this->whereHas('items', function ($q) use ($type) {
            $q->whereIn('return_task_items.type', explode(',', $type));
        });
    }

    /**
     * @param string $status
     */
    public function status(string $status)
    {
        $this->whereIn('return_tasks.status', explode(',', $status));
    }

    /**
     * @param int $id
     */
    public function id(int $id)
    {
        $this->where('id', '=', $id);
    }

    /**
     * @param string $returnTaskIds
     */
    public function returnTaskId(string $returnTaskIds)
    {
        $returnTaskIds = explode(',', $returnTaskIds);
        $this->whereIn('return_tasks.id', $returnTaskIds);
    }

    /**
     * @param int $createdBy
     */
    public function createdBy(int $createdBy)
    {
        $this->where('created_by', '=', $createdBy);
    }

    /**
     * @param int $buyerId
     */
    public function buyerId(int $buyerId)
    {
        $this->whereHas('receipt', function ($q) use ($buyerId) {
            $q->where('buyer_id', $buyerId);
        });
    }

    /**
     * @param string $warehouseIds
     */
    public function warehouseIds(string $warehouseIds)
    {
        $warehouses = explode(',', $warehouseIds);
        $this->whereIn('warehouse_id', $warehouses);
    }

    /**
     * @param bool $ticket
     */
    public function ticket(bool $ticket)
    {
        if ($ticket) {
            $this->whereNotNull('ticket_id');
        } else {
            $this->whereNull('ticket_id');
        }
    }

    /**
     * @param string $createdAt
     */
    public function createdAt(string $createdAt)
    {
        $dates = explode(',', $createdAt);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('return_tasks.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('return_tasks.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $updatedAt
     */
    public function updatedAt(string $updatedAt)
    {
        $dates = explode(',', $updatedAt);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('return_tasks.updated_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('return_tasks.updated_at', [$from, $to]);
        }
    }

    /**
     * @param string $warehouseId
     */
    public function itemsWarehouseId(string $warehouseId)
    {
        $ids = explode(',', $warehouseId);
        $itemsIds = [];
        foreach ($ids as $id) {
            $warehouse = Warehouse::query()->where('id', $id)->first();
            if ($warehouse) {
                $itemsIds =array_merge($itemsIds, $warehouse->getItemIds());
            }
        }
        $returnTaskItems = ReturnTaskItem::query()->where('item_id', '!=', null)->get()->pluck('item_id')->toArray();
        $itemsIds = array_unique($itemsIds);
        foreach ($itemsIds as $index => $itemsId) {
            if (!in_array($itemsId, $returnTaskItems)) {
                unset($itemsIds[$index]);
            }
        }
        if ($itemsIds) {
            $this->whereHas('items', function ($q) use ($itemsIds, $ids) {
                $q->whereIn('return_task_items.item_id', $itemsIds)
                ->where('return_task_items.item_id', '!=', null)
                ->whereIn('return_tasks.warehouse_id', $ids);
            });
        }
    }
}
