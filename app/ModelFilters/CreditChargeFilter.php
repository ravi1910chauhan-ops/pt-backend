<?php

namespace App\ModelFilters;

use App\Models\Auth\User;
use EloquentFilter\ModelFilter;

/**
 * Class CreditChargeFilter
 *
 * @package App\ModelFilters
 */
class CreditChargeFilter extends BaseFilter
{
    /**
     * @param string $type
     */
    public function type(string $type)
    {
        $value = explode(',', $type);
        $this->whereIn('credit_charges.type', $value);
    }

    /**
     * @param string $buyerIds
     */
    public function buyerIds(string $buyerIds)
    {
        $value = explode(',', $buyerIds);
        $this->whereIn('credit_charges.buyer_id', $value);
    }

    /**
     * @param string $role
     */
    public function role(string $role)
    {
        if (strcmp($role, 'buyer') === 0) {
            $this->related('buyer', 'users.role_id', User::ROLE_BUYER)
            ->related('buyer.profile', 'user_profiles.wholesaler', false);
        } else if (strcmp($role, 'wholesaler') === 0) {
            $this->related('buyer.profile', 'user_profiles.wholesaler', true);
        }
    }

    /**
     * @param bool $wholesaler
     */
    public function wholesaler(bool $wholesaler)
    {
        if ($wholesaler) {
            $this->related('buyer', 'users.role_id', User::ROLE_BUYER)
            ->related('buyer.profile', 'user_profiles.wholesaler', true);
        } else {
            $this->related('buyer', 'users.role_id', User::ROLE_BUYER)
            ->related('buyer.profile', 'user_profiles.wholesaler', false);
        }
    }

    /**
     * @param int $userId
     */
    public function createdByUid(int $userId)
    {
        $this->where('credit_charges.created_by', '=', $userId);
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('credit_charges.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('credit_charges.created_at', [$from, $to]);
        }
    }
}
