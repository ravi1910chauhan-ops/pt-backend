<?php

namespace App\ModelFilters;

/**
 * Class InvoiceFilter
 *
 * @package App\ModelFilters
 */
class InvoiceFilter extends BaseFilter
{

    public $relations = [
        'parentItems' => [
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
     * @param string $status
     */
    public function status(string $status)
    {
        $status = explode(',', $status);
        $this->whereIn('invoices.status', $status);
    }

    /**
     * @param string $warehouseIds
     */
    public function warehouse(string $warehouseIds)
    {
        $warehouses = explode(',', $warehouseIds);
        $this->whereIn('invoices.warehouse_id', $warehouses);
    }

    /**
     * @param int $wholesalerId
     */
    public function wholesalerId(int $wholesalerId)
    {
        $wholesalerId = explode(',', $wholesalerId);
        $this->whereIn('invoices.buyer_id', $wholesalerId);
    }

    /**
     * @param int $createdByUid
     */
    public function createdByUid(int $createdByUid)
    {
        $createdByUid = explode(',', $createdByUid);
        $this->whereIn('invoices.created_by', $createdByUid);
    }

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
     * @param bool $serials
     */
    public function serials(bool $serials)
    {
        if ($serials) {
            $this->where('invoices.filter_has_serials', '=', true);
        } else {
            $this->where('invoices.filter_has_serials', '=', false);
        }
    }

    /**
     * @param bool $notes
     */
    public function notes(bool $notes)
    {
        if ($notes) {
            $this->where('invoices.notes', '!=', null);
        } else {
            $this->where('invoices.notes', '=', null);
        }
    }

    /**
     * @param bool $sellercloud
     */
    public function sellercloud(bool $sellercloud)
    {
        if ($sellercloud) {
            $this->where('invoices.sync_id', '!=', null);
        } else {
            $this->where('invoices.sync_id', '=', null);
        }
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('invoices.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('invoices.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $dueDate
     */
    public function dueDate(string $dueDate)
    {
        $dates = explode(',', $dueDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('invoices.due_date', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('invoices.due_date', [$from, $to]);
        }
    }
}
