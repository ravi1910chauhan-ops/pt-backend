<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;
use App\Models\Auth\User;

/**
 * Class SerialHistoryFilter
 *
 * @package App\ModelFilters
 */
class SerialHistoryFilter extends BaseFilter
{

    public $relations = [
        'serialModel.item' => [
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
     * @param int $userId
     */
    public function buyer(int $userId)
    {
        $this->where('b.uid', '=', $userId)->where('role_id', '=', User::ROLE_BUYER);
    }

    /**
     * @param int $userId
     */
    public function buyerId(int $userId)
    {
        $this->where('r.buyer_id', '=', $userId)
            ->where('b.role_id', '=', User::ROLE_BUYER);
    }

    /**
     * @param int $userId
     */
    public function createdByUid(int $userId)
    {
        $this->where('s.created_by', '=', $userId);
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('serial_histories.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('serial_histories.created_at', [$from, $to]);
        }
    }
}
