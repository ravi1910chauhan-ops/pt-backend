<?php

namespace App\ModelFilters;

use App\Models\Warehouse\Warehouse;

/**
 * Class ItemFilter
 *
 * @package App\ModelFilters
 */
class ItemFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->where(function ($q) use ($search) {
            $q->where('items.upc', 'like', '%' . $search . '%')
                ->orWhere('items.sku', 'like', '%' . $search . '%')
                ->orWhere('items.model', 'like', '%' . $search . '%')
                ->orWhere('items.title', 'like', '%' . $search . '%');
        });
    }

    /**
     * @param string $upc
     */
    public function upc(string $upc)
    {
        $this->where('items.upc', 'like', '%' . $upc . '%');
    }

    /**
     * @param string $sku
     */
    public function sku(string $sku)
    {
        $this->where('items.sku', 'like', '%' . $sku . '%');
    }

    /**
     * @param int|string $status
     */
    public function status(int|string $status)
    {
        $this->whereIn('items.status', explode(',', $status));
    }

    /**
     * @param string $warehouseId
     */
    public function warehouseId(string $warehouseId)
    {
        $ids = explode(',', $warehouseId);
        if (count($ids) > 1) {
            $itemsIds = [];
            foreach ($ids as $id) {
                $warehouse = Warehouse::query()->where('id', $id)->first();
                if ($warehouse) {
                    $itemsIds =array_merge($itemsIds, $warehouse->getItemIds());
                }
            }
            $itemsIds = array_unique($itemsIds);
            if ($itemsIds) {
                $this->whereIn('items.id', $itemsIds);
            }
        } else {
            /** @var Warehouse $warehouse */
            $warehouseId = reset($ids);
            $warehouse = Warehouse::query()->where('id', $warehouseId)->first();
            if ($warehouse) {
                $this->whereIn('items.id', $warehouse->getItemIds());
            }
        }
    }

    /**
     * @param string $itemIds
     * @return void
     */
    public function itemIds(string $itemIds)
    {
        $value = explode(',', $itemIds);
        $this->whereIn('items.id', $value);
    }

    /**
     * @param bool $hasCost
     * @return void
     */
    public function hasCost(bool $hasCost)
    {
        if ($hasCost) {
            $this->whereNotNull('items.cost');
        } else {
            $this->whereNull('items.cost');
        }
    }

    /**
     * @param bool $hasPrice
     * @return void
     */
    public function hasPrice(bool $hasPrice)
    {
        if ($hasPrice) {
            $this->whereNotNull('items.price');
        } else {
            $this->whereNull('items.price');
        }
    }

    /**
     * @param bool $hasCommission
     * @return void
     */
    public function hasCommission(bool $hasCommission)
    {
        if ($hasCommission) {
            $this->where('items.commission', '<>', 0);
        } else {
            $this->where('items.commission', 0);
        }
    }

    /**
     * @param bool $hasUpc
     * @return void
     */
    public function hasUpc(bool $hasUpc)
    {
        if ($hasUpc) {
            $this->whereNotNull('items.upc');
        } else {
            $this->whereNull('items.upc');
        }
    }

    /**
     * @param bool $hasAsin
     * @return void
     */
    public function hasAsin(bool $hasAsin)
    {
        if ($hasAsin) {
            $this->whereNotNull('items.asin');
        } else {
            $this->whereNull('items.asin');
        }
    }

    /**
     * @param bool $hasModel
     * @return void
     */
    public function hasModel(bool $hasModel)
    {
        if ($hasModel) {
            $this->whereNotNull('items.model');
        } else {
            $this->whereNull('items.model');
        }
    }

    /**
     * @param bool $hasBrand
     * @return void
     */
    public function hasBrand(bool $hasBrand)
    {
        if ($hasBrand) {
            $this->whereNotNull('items.brand');
        } else {
            $this->whereNull('items.brand');
        }
    }

    /**
     * @param bool $serialRequired
     * @return void
     */
    public function serialRequired(bool $serialRequired)
    {
        if ($serialRequired) {
            $this->where('items.serial_required', 1);
        } else {
            $this->where('items.serial_required', 0);
        }
    }

    /**
     * @param bool $sellercloud
     * @return void
     */
    public function sellercloud(bool $sellercloud)
    {
        if ($sellercloud) {
            $this->where('items.sync', 1);
        } else {
            $this->where('items.sync', 0);
        }
    }

    /**
     * @param bool $hasInventory
     * @return void
     */
    public function hasInventory(bool $hasInventory)
    {
        if ($hasInventory) {
            $this->where('items.inventory', '>', 0);
        } else {
            $this->where('items.inventory', 0)->orWhere('items.inventory', '<', 0);
        }
    }

    /**
     * @param bool $hasReceipts
     * @return void
     */
    public function hasReceipts(bool $hasReceipts)
    {
        if ($hasReceipts) {
            $this->whereHas('receipts');
        } else {
            $this->whereDoesntHave('receipts');
        }
    }

    /**
     * @param bool $hasInvoices
     * @return void
     */
    public function hasInvoices(bool $hasInvoices)
    {
        if ($hasInvoices) {
            $this->whereHas('invoices');
        } else {
            $this->whereDoesntHave('invoices');
        }
    }

    /**
     * @param bool $hasSerials
     * @return void
     */
    public function hasSerials(bool $hasSerials)
    {
        if ($hasSerials) {
            $this->whereHas('serials');
        } else {
            $this->whereDoesntHave('serials');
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
            $this->where('items.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('items.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $receivingDate
     */
    public function receivingDate(string $receivingDate)
    {
        $dates = explode(',', $receivingDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->whereHas('receiptModels', function ($q) use ($from) {
                $q->where('receipts.created_at', '=', $from);
            });
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereHas('receiptModels', function ($q) use ($from, $to) {
                $q->whereBetween('receipts.created_at', [$from, $to]);
            });
        }
    }

    /**
     * @param bool $hasSerials
     * @return void
     */
    public function serials(bool $hasSerials)
    {
        if ($hasSerials) {
            $this->whereHas('serials', function ($q) {
                $q->where('serials.is_used', true);
            });
        } else {
            $this->whereDoesntHave('serials', function ($q) {
                $q->where('serials.is_used', true);
            });
        }
    }

    /**
     * @param bool $receiveByDate
     */
    public function receiveByDate(bool $receiveByDate)
    {
        if ($receiveByDate) {
            $this->where('items.receive_by_date', '!=', null);
        } else {
            $this->where('items.receive_by_date', '=', null);
        }
    }
}
