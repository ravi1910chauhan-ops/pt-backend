<?php

namespace App\ModelFilters;

use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;

/**
 * Class ReceiptFilter
 *
 * @package App\ModelFilters
 */
class ReceiptFilter extends BaseFilter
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
     * @param string $receiptType
     */
    public function receiptType(string $receiptType)
    {
        if ($receiptType == Receipt::RECEIPT_FILTER_PARTIALLY_RECEIVED) {
            $this->partiallyReceived();
        } else {
            $this->where('receipt_type', '=', $receiptType);
        }
    }

    /**
     * @param int $id
     */
    public function id(int $id)
    {
        $this->where('id', '=', $id);
    }

    /**
     * @param string $upc
     */
    public function upc(string $upc)
    {
        $this->related('parentItems', 'items.upc', 'like', '%' . $upc . '%');
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('receipts.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('receipts.created_at', [$from, $to]);
        }
    }

    /**
     * @param bool $void
     */
    public function void(bool $void)
    {
        $this->where('void', '=', $void);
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
            $this->where('receipts.filter_has_serials', '=', true);
        } else {
            $this->where('receipts.filter_has_serials', '=', false);
        }
    }

    public function notes(bool $notes)
    {
        if ($notes) {
            $this->where('notes', '!=', null);
        } else {
            $this->where('notes', '=', null);
        }
    }

    /**
     * @param bool $paid
     */
    public function paid(bool $paid)
    {
        if ($paid) {
            $this->whereHas('payments', function ($q) {
                $q->where('payments.status', Payment::STATUS_SENT);
            });
        } else {
            $this->whereDoesntHave('payments');
        }
    }

    public function verified(bool $notes)
    {
        if ($notes) {
            $this->where('receipts.status', '=', Receipt::STATUS_VERIFIED);
        } else {
            $this->where('receipts.status', '=', Receipt::STATUS_UNVERIFIED);
        }
    }

    /**
     * @param string $warehouseIds
     */
    public function warehouse(string $warehouseIds)
    {
        $warehouses = explode(',', $warehouseIds);
        $this->whereIn('receipts.warehouse_id', $warehouses);
    }

    /**
     * @param int $deliveryMethod
     */
    public function deliveryMethod(int $deliveryMethod)
    {
        $this->where('receipts.delivery_method', '=', $deliveryMethod);
    }

    /**
     * @param bool $wholesaler
     */
    public function wholesaler(bool $wholesaler)
    {
        if (!$wholesaler) {
            $this->related('buyer', 'users.role_id', User::ROLE_BUYER)
                ->related('buyer.profile', 'user_profiles.wholesaler', false);
        } else {
            $this->related('buyer.profile', 'user_profiles.wholesaler', true);
        }
    }

    /**
     * @param int|string $role
     */
    public function role(int|string $role)
    {
        if ($role) {
            $this->related('buyer', 'users.role_id', $role);
        }
    }

    /**
     * @param int $buyerId
     */
    public function buyerId(int $buyerId)
    {
        if ($buyerId) {
            $this->related('buyer', 'users.id', $buyerId);
        }
    }

    /**
     * @param int $createdBy
     */
    public function createdByUid(int $createdBy)
    {
        $this->where('receipts.created_by', '=', $createdBy);
    }

    /**
     * @param string $receiptIds
     */
    public function receiptId(string $receiptIds)
    {
        $receiptIds = explode(',', $receiptIds);
        $this->whereIn('receipts.id', $receiptIds);
    }

    /**
     * @param string $range
     */
    public function receiptIdRange(string $range)
    {
        $range = explode(',', $range);
        if (count($range) == 2) {
            if (empty($range[0]) && !empty($range[1])) {
                $this->where('receipts.id', '<=', (int)$range[1]);
            }
            if (empty($range[1]) && !empty($range[0])) {
                $this->where('receipts.id', '>=', (int)$range[0]);
            }
            if (!empty($range[0]) && !empty($range[1])) {
                $this->whereBetween('receipts.id', [(int)$range[0], (int)$range[1]]);
            }
        }
    }
}
