<?php

namespace App\ModelFilters;

use App\Models\Auth\User;

/**
 * Class PaymentFilter
 *
 * @package App\ModelFilters
 */
class PaymentFilter extends BaseFilter
{

    /**
     * @param string $status
     */
    public function status(string $status)
    {
        $value = explode(',', $status);
        $this->whereIn('payments.status', $value);
    }

    /**
     * @param string $type
     */
    public function type(string $type)
    {
        $value = explode(',', $type);
        $this->whereIn('payments.type', $value);
    }

    /**
     * @param bool $receipt
     */
    public function receipt(bool $receipt)
    {
        if ($receipt) {
            $this->whereNotNull('receipt_id');
        } else {
            $this->whereNull('receipt_id');
        }
    }

    /**
     * @param string $buyerIds
     */
    public function buyerIds(string $buyerIds)
    {
        $value = explode(',', $buyerIds);
        $this->whereIn('payments.user_id', $value);
    }

    /**
     * @param string $role
     */
    public function role(string $role)
    {
        if (strcmp($role, 'buyer') === 0) {
            $this->related('user', 'users.role_id', User::ROLE_BUYER)
            ->related('user.profile', 'user_profiles.wholesaler', false);
        }
        if (strcmp($role, 'wholesaler') === 0) {
            $this->related('user.profile', 'user_profiles.wholesaler', true);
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
            $this->where('payments.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('payments.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $sentDate
     */
    public function sentDate(string $sentDate)
    {
        $dates = explode(',', $sentDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('payments.sent_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('payments.sent_at', [$from, $to]);
        }
    }
    
    /**
     * @param bool $wholesaler
     */
    public function wholesaler(bool $wholesaler)
    {
        if ($wholesaler) {
            $this->related('user', 'users.role_id', User::ROLE_BUYER)
            ->related('user.profile', 'user_profiles.wholesaler', true);
        } else {
            $this->related('user', 'users.role_id', User::ROLE_BUYER)
            ->related('user.profile', 'user_profiles.wholesaler', false);
        }
    }
}
