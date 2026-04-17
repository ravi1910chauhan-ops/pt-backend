<?php

namespace App\ModelFilters;

use App\Models\Receipt\Receipt;

/**
 * Class TrackingNumberFilter
 *
 * @package App\ModelFilters
 */
class TrackingNumberFilter extends BaseFilter
{

    /**
     * @param string $trackingNumber
     */
    public function trackingNumber(string $trackingNumber)
    {
        $this->where('tracking_number', 'like', '%' . $trackingNumber . '%');
    }
    
    /**
     * @param bool $value
     */
    public function received(bool $value)
    {
        if ($value) {
            $this->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->join('receipts', 'receipts.id', 'receipt_id');
        } else {
            $this->whereDoesntHave('receipt');
        }
    }
    
    /**
     * @param bool $value
     */
    public function verified(bool $value)
    {
        $this->where('tracking_numbers.verified', '=', $value ? true : false);
    }
    
    /**
     * @param bool $value
     */
    public function errors(bool $value)
    {
        $this->where('tracking_numbers.errors', '=', $value ? true : false);
    }
    
    /**
     * @param bool $value
     */
    public function reward(bool $value)
    {
        $this->where('tracking_numbers.reward', '=', $value ? true : false);
    }
    
    /**
     * @param bool $value
     */
    public function rejected(bool $value)
    {
        $this->where('tracking_numbers.rejected', '=', $value ? true : false);
    }
    
    /**
     * @param int $userId
     */
    public function createdByUid(int $userId)
    {
        $this->related('user', function ($query) use ($userId) {
            return $query->where('uid', '=', $userId)
                ->orWhere('id', '=', $userId);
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
            $this->where('tracking_numbers.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('tracking_numbers.created_at', [$from, $to]);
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
            $this->orWhereHas('receipt', function ($q) use ($from) {
                $q->where('receipts.created_at', '>=', $from);
            });
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->orWhereHas('receipt', function ($q) use ($from, $to) {
                $q->whereBetween('receipts.created_at', [$from, $to]);
            });
        }
    }
    
    /**
     * @param string $otp
     */
    public function otp(string $otp)
    {
        $this->where('otp', 'like', '%' . $otp . '%');
    }
}
